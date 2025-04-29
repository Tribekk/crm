<?php

namespace App\Modules\Personnel\Services;

use App\Modules\Crm\Modules\Deal\Repository\DealCommissionRepository;
use App\Modules\Personnel\Enums\SalaryType;
use App\Modules\Personnel\Http\Repository\Dto\SalaryDto;
use App\Modules\Personnel\Http\Repository\SalaryRepository;
use App\Modules\Personnel\Models\Salary;
use App\Repository\User\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

readonly class SalaryCalculateService
{
    public function __construct(
        private DealCommissionRepository $dealCommissionRepository,
        private SalaryRepository         $salaryRepository,
        private UserRepository           $userRepository
    )
    {
    }

    /**
     * Подсчет зарплаты за период
     *
     * @param Carbon $period
     *
     * @return void
     */
    public function calculateByPeriod(Carbon $period): void
    {
        $period = $period->startOfMonth();
        $this->calculateProductionByPeriod($period);
        $this->calculateFixedByPeriod($period);
    }

    /**
     * Подсчет ЗП по выработке для МОПов за период
     *
     * @param Carbon $period
     *
     * @return void
     */
    private function calculateProductionByPeriod(Carbon $period): void
    {
        $managers = $this->dealCommissionRepository->getCommissionByPeriodGroupByManager(
            $period->startOfMonth(),
            $period->clone()->endOfMonth()
        );
        foreach ($managers as $manager) {
            $salary = $this->salaryRepository->getProductionByUserAndPeriod(
                $manager->id, $period->format('Y-m-d')
            );
            $salaryDto = new SalaryDto($manager->id, $period);
            $salaryDto->salary = $manager->income_manager;
            $salaryDto->income = $manager->income;
            $salaryDto->type = SalaryType::PRODUCTION;
            if (!$salary) {
                $salaryDto->balance = $salaryDto->salary;
                $this->salaryRepository->create($salaryDto);
                continue;
            }
            $salaryDto->advance = $salary->advance;
            $salaryDto->balance = $salaryDto->salary - $salaryDto->advance;
            $this->salaryRepository->update($salary, $salaryDto);
        }
    }

    /**
     * Подсчет фиксированной ЗП за период
     *
     * @param Carbon $period
     *
     * @return void
     */
    private function calculateFixedByPeriod(Carbon $period): void
    {
        $managerIncomes = collect($this->dealCommissionRepository->getCommissionGroupByPeriodAndManager())
            ->groupBy('manager_user_id')
            ->map(fn($incomes) => collect($incomes)->keyBy('period'));
        $managers = $this->userRepository->getManagerWhereHasSalary();
        foreach ($managers as $manager) {
            (new UserSalaryCalculateService($manager, $this->salaryRepository))
                ->calculate($period, $managerIncomes[$manager->id] ?? new Collection());
        }
    }

    /**
     * Перерасчет после изменения аванса
     *
     * @param Salary    $salary
     * @param SalaryDto $dto
     *
     * @return Salary
     */
    public function calculateOnUpdate(Salary $salary, SalaryDto $dto): Salary
    {
        $sum = $this->dealCommissionRepository->getManagerSalaryByPeriodAndUser(
            $salary->period->clone()->startOfMonth(),
            $salary->period->clone()->endOfMonth(),
            $salary->user_id
        );
        $dto->salary = $sum;
        $dto->balance = round($dto->salary - $dto->advance, 2);
        return $this->salaryRepository->update($salary, $dto);
    }
}
