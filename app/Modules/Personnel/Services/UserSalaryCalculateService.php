<?php

namespace App\Modules\Personnel\Services;

use App\Models\Setting;
use App\Models\User;
use App\Modules\Personnel\Enums\SalaryType;
use App\Modules\Personnel\Http\Repository\Dto\SalaryDto;
use App\Modules\Personnel\Http\Repository\SalaryRepository;
use App\Modules\Personnel\Models\Salary;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class UserSalaryCalculateService
{
    private int|null $min = null;
    private int|null $max = null;
    private int|null $step = null;
    private int|null $salaryIncome = null;
    private int|null $incomeLimit = null;
    public function __construct(private readonly User $user, private readonly SalaryRepository $salaryRepository)
    {
        $this->min = Setting::getSetting('PERSONNEL_SALARY_MIN');
        $this->max = Setting::getSetting('PERSONNEL_SALARY_MAX');
        $this->step = Setting::getSetting('PERSONNEL_SALARY_STEP');
        $this->salaryIncome = Setting::getSetting('PERSONNEL_SALARY_INCOME');
        $this->incomeLimit = Setting::getSetting('PERSONNEL_SALARY_INCOME_LIMIT');
    }

    /**
     * Подсчет зарплаты для сотрудника
     *
     * @param Carbon     $period
     * @param Collection $incomes
     *
     * @return Salary|null
     */
    public function calculate(Carbon $period, Collection $incomes): Salary|null
    {
        // Если принят на работу позже, чем период расчета
        if ($this->user->date_employment > $period->clone()->endOfMonth()) {
            return null;
        }

        if (
            empty($this->salaryIncome)
            || empty($this->min)
            || empty($this->max)
            || empty($this->step)
            || empty($this->incomeLimit)
        ) {
            return null;
        }

        $lastSalary = $this->salaryRepository->getFixedByUserAndPeriod(
            $this->user->id, $period->clone()->addMonths(-1)->format('Y-m-d')
        );

        // Доход нарастающим итогом за предыдущий период
        $lastSalaryIncomeSum = $lastSalary->income_sum ?? 0;
        // Значение шага за предыдущий период (сколько раз выполнен "план")
        $lastSalaryStep = $lastSalary->step ?? 0;
        // На начало 2025 года за предыдущий период берутся фиксированные значения из БД
        if ($period->format('Y-m-d') === '2025-01-01') {
            $lastSalaryIncomeSum = $this->user->income_start ?? 0;
            $lastSalaryStep = $this->user->step_start ?? 0;
        }

        $salary = $this->salaryRepository->getFixedByUserAndPeriod(
            $this->user->id, $period->format('Y-m-d')
        );

        $salaryDto = new SalaryDto($this->user->id, $period);
        $salaryDto->type = SalaryType::FIXED;

        // Доход за период
        $salaryDto->income = (float)($incomes[$period->format('Y-m-d')]->income ?? 0);

        // Доход нарастающим итогом
        $salaryDto->incomeSum = $salaryDto->income + $lastSalaryIncomeSum;

        // Сколько раз выполнен "план"
        $salaryDto->step = intval($salaryDto->incomeSum / $this->salaryIncome);

        // Расчет среднего дохода за последние три месяца
        // Для января и февраля 2025 года данных в платформе нет - они фиксируются в БД:
        // доход за ноябрь и декабрь 2024 года
        $lastMonth = $period->clone()->addMonths(-1)->format('Y-m-d');
        $lastMonthIncome = $lastMonth === '2024-12-01' ? $this->user->income_12_24 : (float)($incomes[$lastMonth]->income ?? 0);

        $lastLastMonth = $period->clone()->addMonths(-2)->format('Y-m-d');
        $lastLastMonthIncome = $lastLastMonth === '2024-11-01'
            ? $this->user->income_11_24
            : ($lastLastMonth === '2024-12-01'
                ? $this->user->income_12_24
                : (float)($incomes[$lastMonthIncome]->income ?? 0));

        $salaryDto->incomeAvg = ($salaryDto->income + $lastMonthIncome + $lastLastMonthIncome) / 3;

        // В зависимости от того, сколько еще было выполнено "планов" в сравнении с предыдущим месяцем - поднимаем ставку
        // В случае, если средних доход за последние 3 месяца ниже PERSONNEL_SALARY_INCOME_LIMIT, ставка падает на минимальную
        // Максимальная ставка не должна превышать PERSONNEL_SALARY_MAX
        $stepDifference = $salaryDto->step - $lastSalaryStep;
        $salaryDto->fullTimeSalary = ($salaryDto->incomeAvg < $this->incomeLimit)
            ? $this->min
            : $this->min + min($stepDifference * $this->step, $this->max);

        // Перерасчет ставки в зависимости от того, сколько отработал сотрудник в периоде
        $workingUserDays = ProductionCalendarService::getCountWorkingDaysByUser(
            max($period, $this->user->date_employment),
            $period->clone()->endOfMonth(),
            $this->user->id
        );
        $workingDays = ProductionCalendarService::getCountWorkingDays(
            $period,
            $period->clone()->endOfMonth(),
        );
        $salaryDto->salary = round(($salaryDto->fullTimeSalary * $workingUserDays) / $workingDays, 2);
        $salaryDto->balance = $salaryDto->salary - ($salary->advance ?? 0);

        return $salary
            ? $this->salaryRepository->update($salary, $salaryDto)
            : $this->salaryRepository->create($salaryDto);
    }
}
