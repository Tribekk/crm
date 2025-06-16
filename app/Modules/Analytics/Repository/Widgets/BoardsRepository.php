<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmState;
use App\Modules\Crm\Modules\Boards\Repository\BoardRepository;
use Illuminate\Support\Facades\DB;

class BoardsRepository
{
    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $select = "WITH stat as (SELECT COUNT(*) as count,
                SUM(exec_sum + credit_sum) as sum,
                crm_deals.board_id,
                crm_states.id as state_id
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_deals.created_at >= :from
                AND crm_deals.created_at <= :to ";
        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $select .= " AND crm_deals.manager_user_id IN ($managers) ";
        }
        $select .= "GROUP BY crm_deals.board_id, crm_states.id)";
        $select .= "SELECT crm_boards.id as board_id,
            crm_boards.title as board_title,
            stat.state_id as state_id,
            stat.count as count,
            stat.sum as sum
        FROM crm_boards
        LEFT JOIN stat ON stat.board_id = crm_boards.id
        LEFT JOIN crm_states ON crm_states.id = stat.state_id";

        return $this->prepare(
            DB::select($select, [
                'from' => $filter->getFrom(),
                'to' => $filter->getTo()
            ])
        );
    }

    private function prepare(array $result): array
    {
        $groupsResult = collect($result)->filter(fn($item) => !empty($item->state_id))->groupBy(['board_id', 'state_id']);
        $result = [];
        (new BoardRepository())->getAll()->each(function (CrmBoard $board) use ($groupsResult, &$result) {
            $items = [];
            /** @var CrmState $state */
            foreach ($board->states as $state) {
                $data = [
                    'board_id' => $board->id,
                    'board_title' => $board->title,
                    'state' => $state->id,
                    'state_title' => $state->title,
                    'count' => 0,
                    'sum' => 0,
                ];
                if (!empty($value = $groupsResult[$board->id][$state->id][0] ?? null)) {
                    $data['count'] = $value->count;
                    $data['sum'] = $value->sum;
                }
                $items[] = $data;
            }
            $result[] = [
                'board_id' => $board->id,
                'board_title' => $board->title,
                'state' => null,
                'state_title' => 'Всего',
                'count' => collect($items)->sum('count'),
                'sum' => collect($items)->sum('sum'),
            ];
            $result = array_merge($result, $items);
        });
        return collect($result)->groupBy('board_id')
            ->map(function ($items) {
                return [
                    'board_title' => $items[0]['board_title'],
                    'board_id' => $items[0]['board_id'],
                    'items' => $items
                ];
            })
            ->values()->toArray();
    }
}
