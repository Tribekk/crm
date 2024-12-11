<?php

namespace App\Modules\Analytics\Repository;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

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
        $params = [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ];
        $selectWith ="WITH stat as (SELECT COUNT(*) as count, SUM(exec_sum + credit_sum) as sum, board_id, state
            FROM crm_deals
            WHERE crm_deals.created_at >= :from
                AND crm_deals.created_at <= :to ";
        if ($filter->onlyMy() && (auth()->user()->id ?? null)) {
            $selectWith .= "AND crm_deals.responsible_user_id = :responsible_user_id ";
            $params['responsible_user_id'] = auth()->user()->id ?? '';
        }
        $selectWith .= "GROUP BY board_id, state)";
        return DB::select("{$selectWith} {$this->select} {$this->join}", $params);
    }
}
