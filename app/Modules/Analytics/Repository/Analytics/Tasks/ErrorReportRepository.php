<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class ErrorReportRepository
{
    protected string $select = "WITH stat as (
            SELECT responsible_id,
                   COUNT(*) as count
            FROM tasks
            WHERE tasks.finish_date >= :from
              AND tasks.finish_date <= :to
              AND tasks.status = 'FINISHED'
            GROUP BY responsible_id
        ), stat_with_errors as (
            SELECT responsible_id,
                   COUNT(*) as count
            FROM tasks
            WHERE tasks.finish_date >= :from
              AND tasks.finish_date <= :to
              AND tasks.has_error = TRUE
              AND tasks.status = 'FINISHED'
            GROUP BY responsible_id
        )
        SELECT
            users.id as id,
            users.fio as fio,
            curators.id as curator_id,
            curators.fio as curator_fio,
            CASE WHEN stat.count IS NULL THEN 0 ELSE stat.count END as count,
            CASE WHEN stat_with_errors.count IS NULL THEN 0 ELSE stat_with_errors.count END as with_errors_count,
            CASE
                WHEN stat.count IS NULL THEN 0
                WHEN stat.count = 0 THEN 0
                ELSE ROUND(((stat.count::numeric - stat_with_errors.count::numeric) / stat.count::numeric) * 100, 2)
            END as percent
        FROM users
            JOIN stat_with_errors ON stat_with_errors.responsible_id = users.id
            JOIN stat ON stat.responsible_id = users.id
            JOIN users as curators ON curators.id = users.curator_id
        ORDER BY curators.fio, users.fio";

    /**
     * @param FilterDTO $filter
     * @param SortDTO   $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO $sort): array
    {
        $query = "SELECT * FROM ({$this->select}) as tasks " . $this->sort($sort);
        return DB::select($query, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
    }

    /**
     * @param SortDTO|null $sort
     *
     * @return string
     */
    protected function sort(SortDTO $sort = null): string
    {
        return $sort->isEmpty()
            ? ''
            : 'ORDER BY ' . $sort->getColumn() . ' ' . $sort->getDirection();
    }
}
