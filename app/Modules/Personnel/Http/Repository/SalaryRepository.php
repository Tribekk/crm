<?php

namespace App\Modules\Personnel\Http\Repository;

use App\Modules\Personnel\Enums\SalaryType;
use App\Modules\Personnel\Http\Repository\Dto\SalaryDto;
use App\Modules\Personnel\Models\Salary;
use App\Repository\BaseAbstract;

class SalaryRepository extends BaseAbstract
{
    public function __construct(Salary $salary)
    {
        parent::__construct($salary);
    }

    public function getProductionByUserAndPeriod(string $userId, string $period): ?Salary
    {
        return Salary::where('user_id', $userId)
            ->where('period', $period)
            ->where('type', SalaryType::PRODUCTION)
            ->first();
    }

    public function getFixedByUserAndPeriod(string $userId, string $period): ?Salary
    {
        return Salary::where('user_id', $userId)
            ->where('period', $period)
            ->where('type', SalaryType::FIXED)
            ->first();
    }

    public function getLastFixedByUser(string $userId, string $period): ?Salary
    {
        return Salary::where('user_id', $userId)
            ->where('type', SalaryType::FIXED)
            ->where('period', '<', $period)
            ->orderByDesc('period')
            ->first();
    }

    public function create(SalaryDto $dto): Salary
    {
        return Salary::create([
            'user_id' => $dto->userId,
            'period' => $dto->period,
            'full_time_salary' => $dto->fullTimeSalary,
            'salary' => $dto->salary,
            'advance' => $dto->advance,
            'advancePaidFor' => $dto->advancePaidFor,
            'officialSalary' => $dto->officialSalary,
            'balance' => $dto->balance,
            'paid' => $dto->paid,
            'paidFor' => $dto->paidFor,
            'type' => $dto->type,
            'income' => $dto->income,
            'income_sum' => $dto->incomeSum,
            'income_avg' => $dto->incomeAvg,
            'step' => $dto->step,
        ]);
    }

    public function update(Salary $salary, SalaryDto $dto): Salary
    {
        $salary->type = $dto->type;
        $salary->income = $dto->income;
        $salary->full_time_salary = !is_null($dto->fullTimeSalary) ? $dto->fullTimeSalary : $salary->full_time_salary;
        $salary->salary = !is_null($dto->salary) ? $dto->salary : $salary->salary;
        $salary->advance = !is_null($dto->advance) ? $dto->advance : $salary->advance;
        $salary->advance_paid_for = !is_null($dto->advancePaidFor) ? $dto->advancePaidFor : $salary->advance_paid_for;
        $salary->official_salary = !is_null($dto->officialSalary) ? $dto->officialSalary : $salary->official_salary;
        $salary->balance = !is_null($dto->balance) ? $dto->balance : $salary->balance;
        $salary->paid = !is_null($dto->paid) ? $dto->paid : $salary->paid;
        $salary->paid_for = !is_null($dto->paidFor) ? $dto->paidFor : $salary->paid_for;
        $salary->income_sum = !is_null($dto->incomeSum) ? $dto->incomeSum : $salary->income_sum;
        $salary->income_avg = !is_null($dto->incomeAvg) ? $dto->incomeAvg : $salary->income_avg;
        $salary->step = !is_null($dto->step) ? $dto->step : $salary->step;
        $salary->save();
        return $salary;
    }
}
