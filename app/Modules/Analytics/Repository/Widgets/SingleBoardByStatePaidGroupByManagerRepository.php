<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Service\User\UserManagerService;
use Illuminate\Support\Facades\DB;

class SingleBoardByStatePaidGroupByManagerRepository extends AbstractSingleBoardRepository
{
    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        if (empty($this->board)) {
            return [];
        }
        $select = "SELECT COUNT(*) as count,
                SUM(exec_sum + credit_sum) as sum,
                SUM(crm_deal_commissions.budget_company) budget_company,
                manager_user_id as manager_id
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.board_id = :boardId ";
        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $select .= " AND crm_deals.manager_user_id IN ($managers) ";
        }
        $select .= "GROUP BY manager_user_id";

        return $this->prepare(
            DB::select($select, [
                'from' => $filter->getFrom(),
                'to' => $filter->getTo(),
                'boardId' => $this->board->id
            ])
        );
    }

    /**
     * @param array $result
     *
     * @return array
     */
    private function prepare(array $result): array
    {
        $groupsResult = collect($result)->filter(fn($item) => !empty($item->manager_id))->groupBy('manager_id');
        $departments = UserManagerService::getManagersGroupByDepartment();
        $result = [];
        foreach ($departments as $department) {
            $managers = [];
            foreach ($department['managers'] as $manager) {
                $managers[] = [
                    'manager_id' => $manager['manager_id'],
                    'manager_fio' => $manager['manager_fio'],
                    'count' => $groupsResult[$manager['manager_id']][0]->count ?? 0,
                    'sum' => $groupsResult[$manager['manager_id']][0]->sum ?? 0,
                    'budget_company' => $groupsResult[$manager['manager_id']][0]->budget_company ?? 0,
                ];
            }
            $result[] = [
                'department_id' => $department['department_id'],
                'department_title' => $department['department_title'],
                'managers' => $managers,
                'count' => collect($managers)->sum('count'),
                'sum' => collect($managers)->sum('sum'),
                'budget_company' => collect($managers)->sum('budget_company'),
            ];
        }
        return $result;
    }
}
