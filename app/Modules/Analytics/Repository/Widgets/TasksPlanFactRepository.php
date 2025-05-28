<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TasksPlanFactRepository extends AbstractTasksRepository
{
    protected array $scheme = [
        'estimate' => 0,
        'estimate_in_hours' => 0,
        'counted' => 0,
        'counted_in_hours' => 0,
        'percent' => 0,
    ];

    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        $select = "WITH stat as (
                SELECT responsible_id,
                       responsible_curator_id,
                       SUM(tasks.estimate_in_minutes) * 60 as estimate,
                       SUM(task_times.counted) as lead_time
                FROM tasks
                JOIN users ON users.id = tasks.responsible_id
                JOIN positions ON positions.id = users.position_id
                LEFT JOIN task_times ON task_times.task_id = tasks.id
                WHERE tasks.finish_date >= :from
                    AND tasks.finish_date <= :to
                    AND tasks.status = 'FINISHED'
                    AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                    AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
                    AND (users.date_employment IS NULL OR users.date_employment <= :to)
                    AND positions.is_analyst = TRUE
                GROUP BY responsible_id, responsible_curator_id
            )
            SELECT
                users.id as id,
                users.fio as fio,
                users.curator_id as curator_id,
                curators.id as curator_id,
                curators.fio as curator_fio,
                CASE WHEN stat.estimate IS NULL THEN 0 ELSE stat.estimate END as estimate,
                CASE WHEN stat.estimate IS NULL THEN 0 ELSE ROUND(stat.estimate::numeric / (60 * 60), 0) END as estimate_in_hours,
                CASE WHEN stat.lead_time IS NULL THEN 0 ELSE stat.lead_time END as counted,
                CASE WHEN stat.lead_time IS NULL THEN 0 ELSE ROUND(stat.lead_time::numeric / (60 * 60), 0) END as counted_in_hours,
                CASE
                    WHEN stat.estimate IS NULL THEN 0
                    WHEN stat.estimate = 0 THEN 0
                    ELSE ROUND(((stat.lead_time::numeric / stat.estimate::numeric) * 100) - 100, 2)
                END as percent
            FROM users
            JOIN stat ON stat.responsible_id = users.id
            LEFT JOIN users as curators ON curators.id = stat.responsible_curator_id";

        return $this->prepare(
            DB::select($select, [
                'from' => $this->filter->getFrom(),
                'to' => $this->filter->getTo()
            ])
        );
    }

    protected function sum(array $curator): array
    {
        $estimate = $curator['persons']->sum('estimate');
        $counted = $curator['persons']->sum('counted');
        return array_merge($curator, [
            'estimate' => $estimate,
            'estimate_in_hours' => round($estimate / (60 * 60), 0),
            'counted' => $counted,
            'counted_in_hours' => round($counted / (60 * 60), 0),
            'percent' => empty($counted) ? 0 : round(100 - ($estimate / $counted) * 100),
        ]);
    }
}
