<?php

namespace App\Modules\Analytics\Repository;

use App\Crm\Modules\Boards\Repository\BoardRepository;
use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;
use function Clue\StreamFilter\fun;

class DesktopRepository
{
    protected string $selectWith = "WITH stat as (SELECT
                    COUNT(*) as count,
                    SUM(exec_sum + credit_sum) as sum,
                    board_id,
                    state
              FROM crm_deals
              WHERE crm_deals.created_at >= :from
                AND crm_deals.created_at <= :to
              GROUP BY board_id, state)
    ";

    protected string $select = "SELECT crm_boards.id as board_id,
            crm_boards.title as board_title,
            stat.state as state,
            stat.count as count,
            stat.sum as sum
        FROM crm_boards
    ";

    protected string $join = "LEFT JOIN stat ON stat.board_id = crm_boards.id";

    protected array $totalFields = [
        'count',
        'sum',
    ];

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $params = ['from' => $filter->getFrom(), 'to' => $filter->getTo()];
        $selectWith = "WITH stat as (SELECT COUNT(*) as count, SUM(exec_sum + credit_sum) as sum, board_id, state
            FROM crm_deals
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND state IS NOT NULL ";
        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $selectWith .= "AND crm_deals.manager_user_id IN ($managers)";
        }
        $selectWith .= "GROUP BY board_id, state)";
        return $this->prepare(DB::select("{$selectWith} {$this->select} {$this->join}", $params));
    }

    private function prepare(array $result): array
    {
        $groupsResult = collect($result)->filter(fn($item) => !empty($item->state))->groupBy(['board_id', 'state']);
        $result = [];
        (new BoardRepository())->getAll()->each(function ($board) use ($groupsResult, &$result) {
            foreach ($board->type->getStates() as $state) {
                $data = [
                    'board_id' => $board->id,
                    'board_title' => $board->title,
                    'state' => $state->value,
                    'state_title' => $board->type->getStateTitle($state->value),
                    'count' => 0,
                    'sum' => 0,
                ];
                if (!empty($value = $groupsResult[$board->id][$state->value][0] ?? null)) {
                    $data['count'] = $value->count;
                    $data['sum'] = $value->sum;
                }
                $result[] = $data;
            }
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
