<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MonitoringClosedTaskRepository
{
    protected string $select = "WITH curators_closed_tasks as (
        SELECT responsibles.curator_id, COUNT(*)
        FROM tasks
        JOIN users as responsibles ON responsibles.id = tasks.responsible_id
        WHERE tasks.status = 'FINISHED'
            AND tasks.taskable_type = 'App\Crm\Models\CrmDeal'
            AND tasks.finish_date >= :from
            AND tasks.finish_date <= :to
        GROUP BY responsibles.curator_id
    ),

    curators_closed_tasks_24 as (
        SELECT responsibles.curator_id, COUNT(*)
        FROM tasks
            JOIN users as responsibles ON responsibles.id = tasks.responsible_id
        WHERE tasks.status = 'FINISHED'
            AND tasks.taskable_type = 'App\Crm\Models\CrmDeal'
            AND tasks.finish_date >= :from24
            AND tasks.finish_date <= :to24
        GROUP BY responsibles.curator_id
    ),

    curators_created_tasks_24 as (
        SELECT responsibles.curator_id, COUNT(*)
        FROM tasks
            JOIN users as responsibles ON responsibles.id = tasks.responsible_id
        WHERE tasks.taskable_type = 'App\Crm\Models\CrmDeal'
            AND tasks.created_at >= :from24
            AND tasks.created_at <= :to24
        GROUP BY responsibles.curator_id
    )

    SELECT
        curators.fio as curators_fio,
        curators_closed_tasks.count as closed_tasks_count,
        curators_closed_tasks_24.count as closed_tasks_24_count,
        curators_created_tasks_24.count as tasks_24_count,
        CASE WHEN curators_created_tasks_24.count = 0 THEN 0
             ELSE ((curators_closed_tasks_24.count * 100) / curators_created_tasks_24.count)
        END closed_tasks_percent
    FROM department_curators
    JOIN departments ON departments.id = department_curators.department_id
    JOIN users as curators ON curators.id = department_curators.user_id
    LEFT JOIN curators_closed_tasks ON curators_closed_tasks.curator_id = department_curators.user_id
    LEFT JOIN curators_closed_tasks_24 ON curators_closed_tasks_24.curator_id = department_curators.user_id
    LEFT JOIN curators_created_tasks_24 ON curators_created_tasks_24.curator_id = department_curators.user_id
    WHERE departments.title = 'Аналитика'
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
            'from24' => Carbon::now()->addDay(-1)->format('Y-m-d H:i:s'),
            'to24' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);
    }
}
