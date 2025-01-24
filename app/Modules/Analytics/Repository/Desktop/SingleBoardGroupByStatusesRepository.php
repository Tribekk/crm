<?php

namespace App\Modules\Analytics\Repository\Desktop;

use App\Crm\Models\CrmBoard;
use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

class SingleBoardGroupByStatusesRepository extends AbstractSingleBoardRepository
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
                state
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.board_id = :boardId ";
        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $select .= "AND crm_deals.manager_user_id IN ($managers)";
        }
        $select .= "GROUP BY state";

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
        $groupsResult = collect($result)->filter(fn($item) => !empty($item->state))->groupBy('state');
        $result = [];
        foreach ($this->board->type->getStates() as $state) {
            $data = [
                'state' => $state->value,
                'state_title' => $this->board->type->getStateTitle($state->value),
                'count' => 0,
                'sum' => 0,
                'budget_company' => 0,
            ];
            if (!empty($value = $groupsResult[$state->value][0] ?? null)) {
                $data['count'] = $value->count;
                $data['sum'] = $value->sum;
                $data['budget_company'] = $value->budget_company;
            }
            $result[] = $data;
        }
        return $result;
    }
}
