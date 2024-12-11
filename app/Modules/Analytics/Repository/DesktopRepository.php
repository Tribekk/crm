<?php

namespace App\Modules\Analytics\Repository;

class DesktopRepository extends AbstractDealAnalyticsRepository
{
    protected string $selectWith = "WITH stat as (SELECT
                    COUNT(*) as count,
                    SUM(exec_sum + credit_sum) as sum,
                    board_id,
                    state
              FROM crm_deals
              WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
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
}
