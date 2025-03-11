<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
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
        CASE WHEN curators_closed_tasks.count = 0 THEN 0
             ELSE ((curators_closed_tasks_24.count * 100) / curators_closed_tasks.count)
        END closed_tasks_percent
    FROM department_curators
    JOIN departments ON departments.id = department_curators.department_id
    JOIN users as curators ON curators.id = department_curators.user_id
    LEFT JOIN curators_closed_tasks ON curators_closed_tasks.curator_id = department_curators.user_id
    LEFT JOIN curators_closed_tasks_24 ON curators_closed_tasks_24.curator_id = department_curators.user_id
    WHERE departments.is_analysts = true
        AND curators.is_blocked = false
";

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        return DB::select($this->select, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
    }
}
