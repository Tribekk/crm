<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class MonitoringClosedTaskRepository
{
    protected string $select = "WITH curators_closed_tasks as (
        SELECT tasks.responsible_curator_id as curator_id, COUNT(*)
        FROM tasks
        WHERE tasks.status = 'FINISHED'
            AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            AND tasks.finish_date >= :from
            AND tasks.finish_date <= :to
        GROUP BY tasks.responsible_curator_id
    ),

    curators_closed_tasks_24 as (
        SELECT tasks.responsible_curator_id as curator_id, COUNT(*)
        FROM tasks
        WHERE tasks.status = 'FINISHED'
            AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            AND tasks.finish_date >= :from
            AND tasks.finish_date <= :to
            AND ((EXTRACT(EPOCH FROM (tasks.finish_date - tasks.responsible_date)) / (60 * 60))) < 24
        GROUP BY tasks.responsible_curator_id
    )

    SELECT
        curators.id as curator_id,
        curators.fio as curator_fio,
        curators_closed_tasks.count as closed_tasks_count,
        curators_closed_tasks_24.count as closed_tasks_24_count,
        CASE
            WHEN curators_closed_tasks.count = 0 THEN 0
            ELSE ((curators_closed_tasks_24.count * 100) / curators_closed_tasks.count)
        END closed_tasks_percent
    FROM users as curators
    JOIN positions as curator_positions ON curator_positions.id = curators.position_id
    LEFT JOIN curators_closed_tasks ON curators_closed_tasks.curator_id = curators.id
    LEFT JOIN curators_closed_tasks_24 ON curators_closed_tasks_24.curator_id = curators.id
    WHERE curator_positions.is_curator = TRUE AND curators.is_blocked = FALSE
";

    /**
     * @param FilterDTO    $filter
     * @param SortDTO|null $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort): array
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
    protected function sort(SortDTO|null $sort = null): string
    {
        return (is_null($sort) || $sort->isEmpty())
            ? ''
            : 'ORDER BY ' . $sort->getColumn() . ' ' . $sort->getDirection();
    }
}
