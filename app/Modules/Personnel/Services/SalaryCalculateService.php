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
}
