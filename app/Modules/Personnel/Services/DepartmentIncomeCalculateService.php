<?php

namespace App\Modules\Personnel\Services;

use App\Models\User;
use App\Modules\Crm\Modules\Deal\Repository\DealCommissionRepository;
use App\Modules\Personnel\Http\Repository\DepartmentIncomeRepository;
use App\Modules\Personnel\Http\Repository\Dto\DepartmentIncomeDto;
use App\Modules\Personnel\Models\DepartmentIncome;
use App\Repository\User\UserRepository;
use Carbon\Carbon;

readonly class DepartmentIncomeCalculateService
{
    public function __construct(
        private DealCommissionRepository   $dealCommissionRepository,
        private DepartmentIncomeRepository $departmentIncomeRepository,
        private UserRepository             $userRepository
    )
    {
    }

    /**
     * Подсчет доходов за период
     *
     * @param Carbon $period
     *
     * @return void
     */
    public function calculateByPeriod(Carbon $period): void
    {
        $periods = $this->getPeriods($period);
        $leaders = $this->userRepository->getAllManagerLeadersWithDepartments()->map(function (User $leader) {
            return [
                'id' => $leader->id,
                'department_id' => $leader->department_id,
            ];
        })->toArray();

        foreach ($periods as $i => $week) {
            $periods[$i]['items'] = $leaders;
            $leaderIncome = collect($this->dealCommissionRepository->getIncomeByPeriodGroupByLeader(
                $week['from'],
                $week['to'],
            ))->keyBy('leader_user_id');
            foreach ($periods[$i]['items'] as $j => $leader) {
                $dto = new DepartmentIncomeDto($leader['department_id'], $week['from'], $week['to']);
                $dto->income = $leaderIncome[$leader['id']]->income ?? 0;
                $this->departmentIncomeRepository->updateOrCreateIncome($dto);
            }
        }
    }

    /**
     * Получить периоды месяца
     *
     * @param Carbon $period
     *
     * @return array
     */
    private function getPeriods(Carbon $period): array
    {
        $from = $period->clone()->startOfMonth();
        $current = $from->clone();
        $periods = [];

        while ($current->month === $period->month) {
            if ($current->isMonday()) {
                $periods[] = [
                    'from' => $from->clone(),
                    'to' => $current->clone()->addDays(-1)->endOfDay(),
                ];
                $from = $current->clone();
            }
            $current->addDay();
        }

        if (!$current->isMonday()) {
            $periods[] = [
                'from' => $from->clone(),
                'to' => $from->clone()->endOfMonth(),
            ];
        }

        return $periods;
    }

    /**
     * Изменить план
     *
     * @param DepartmentIncome $departmentIncome
     * @param float|null       $incomePlan
     *
     * @return DepartmentIncome
     */
    public function updateIncomePlan(DepartmentIncome $departmentIncome, ?float $incomePlan): DepartmentIncome
    {
        $dto = new DepartmentIncomeDto($departmentIncome->department_id, $departmentIncome->from, $departmentIncome->to);
        $dto->incomePlan = $incomePlan;
        return $this->departmentIncomeRepository->updateOrCreateIncomePlan($dto);
    }
}
