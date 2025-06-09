<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class MonitoringClosedTaskRepository
{
    protected string $select = "WITH closed_tasks as (
        SELECT tasks.responsible_id as responsible_id,
            COUNT(tasks.*) as count
        FROM tasks
        JOIN users ON users.id = tasks.responsible_id
        JOIN positions ON positions.id = users.position_id
        WHERE tasks.status = 'FINISHED'
            AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            AND tasks.finish_date >= :from
            AND tasks.finish_date <= :to
            AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
            AND (users.date_employment IS NULL OR users.date_employment <= :to)
            AND (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
        GROUP BY tasks.responsible_id
    ),

    closed_tasks_24 as (
        SELECT tasks.responsible_id as responsible_id,
            COUNT(tasks.*) as count
        FROM tasks
        JOIN users ON users.id = tasks.responsible_id
        JOIN positions ON positions.id = users.position_id
        WHERE tasks.status = 'FINISHED'
            AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            AND tasks.finish_date >= :from
            AND tasks.finish_date <= :to
            AND (
              CASE WHEN tasks.responsible_date IS NULL THEN 0
              ELSE EXTRACT(EPOCH FROM (tasks.finish_date - tasks.responsible_date)) END
            ) <= 86400
            AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
            AND (users.date_employment IS NULL OR users.date_employment <= :to)
            AND (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
        GROUP BY tasks.responsible_id
    )

    SELECT
        curators.id as curator_id,
        curators.fio as curator_fio,
        SUM(closed_tasks.count) as closed_tasks_count,
        SUM(closed_tasks_24.count) as closed_tasks_24_count,
        CASE
            WHEN SUM(closed_tasks.count) = 0 THEN 0
            ELSE ROUND((SUM(closed_tasks_24.count)::numeric * 100) / SUM(closed_tasks.count)::numeric, 2)
        END AS closed_tasks_percent
    FROM users
    JOIN positions ON positions.id = users.position_id
    JOIN users as curators ON curators.id = users.curator_id
    LEFT JOIN closed_tasks ON closed_tasks.responsible_id = users.id
    LEFT JOIN closed_tasks_24 ON closed_tasks_24.responsible_id = users.id
    WHERE (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
    GROUP BY curators.id, curators.fio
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
