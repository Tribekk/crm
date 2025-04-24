<?php

namespace App\Modules\Personnel\Services;

use App\Modules\Crm\Modules\Deal\Repository\DealSalaryRepository;
use App\Modules\Personnel\Http\Repository\Dto\SalaryDto;
use App\Modules\Personnel\Http\Repository\SalaryRepository;
use App\Modules\Personnel\Models\Salary;
use Carbon\Carbon;

readonly class SalaryCalculateService
{
    public function __construct(
        private DealSalaryRepository $dealSalaryRepository,
        private SalaryRepository     $salaryRepository,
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
        $managers = $this->dealSalaryRepository->getManagerSalaryByPeriod(
            $period->startOfMonth(),
            $period->clone()->endOfMonth()
        );
        foreach ($managers as $manager) {
            $salary = $this->salaryRepository->getByUserAndPeriod(
                $manager->id, $period->format('Y-m-d')
            );
            $salaryDto = new SalaryDto($manager->id, $period);
            $salaryDto->salary = $manager->sum;
            if (!$salary) {
                $salaryDto->balance = $salaryDto->salary;
                $this->salaryRepository->create($salaryDto);
                continue;
            }
            $salaryDto->balance = $salaryDto->salary - $salaryDto->advance;
            $this->salaryRepository->update($salary, $salaryDto);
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
        $sum = $this->dealSalaryRepository->getManagerSalaryByPeriodAndUser(
            $salary->period->clone()->startOfMonth(),
            $salary->period->clone()->endOfMonth(),
            $salary->user_id
        );
        $dto->salary = $sum;
        $dto->balance = round($dto->salary - $dto->advance, 2);
        return $this->salaryRepository->update($salary, $dto);
    }
}
