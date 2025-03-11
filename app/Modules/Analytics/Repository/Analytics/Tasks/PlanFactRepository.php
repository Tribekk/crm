<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

class PlanFactRepository
{
    protected string $select = "WITH stat as (SELECT tasks.responsible_id as responsible_id,
        tasks.responsible_curator_id as curator_id,
        COUNT(*) as count,
        (SUM(tasks.estimate_in_minutes) * 60) AS estimate,
        SUM(tasks_lead_times.lead_time) AS lead_time,
        ((SUM(tasks.estimate_in_minutes) * 60) - SUM(tasks_lead_times.lead_time)) as deviation
        FROM tasks
        LEFT JOIN (
            SELECT tasks.id, SUM(EXTRACT(EPOCH FROM(task_work_logs.finished_at - task_work_logs.started_at))) AS lead_time
            FROM tasks
                     JOIN task_work_logs ON task_work_logs.task_id = tasks.id
            GROUP BY tasks.id
        ) as tasks_lead_times ON tasks_lead_times.id = tasks.id
        WHERE tasks.status = 'FINISHED'
          AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
          AND tasks.finish_date >= :from
          AND tasks.finish_date <= :to
        GROUP BY tasks.responsible_id, tasks.responsible_curator_id)

SELECT
    curators.id as curator_id,
    curators.fio as curator_fio,
    users.id as user_id,
    users.fio as user_fio,
    stat.count as count,
    stat.estimate as estimate,
    stat.lead_time as lead_time,
    stat.deviation as deviation,
    (stat.deviation / (60 * 60)) as deviation_in_hours,
    CASE WHEN stat.estimate != 0 THEN ((stat.deviation / stat.estimate) * 100) ELSE 0 END as deviation_percent,
    CASE WHEN stat.deviation > 0 THEN true ELSE false END as is_positive
FROM users
JOIN departments ON departments.id = users.department_id
JOIN stat ON users.id = stat.responsible_id
LEFT JOIN users as curators ON curators.id = stat.curator_id
WHERE departments.is_analysts = true AND users.is_blocked = false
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
