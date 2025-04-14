<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalystWorkloadRepository extends AbstractTasksRepository
{
    protected array $scheme = [
        'count' => 0,
        'estimate_sum' => 0,
        'estimate_in_hour_sum' => 0,
        'planned_finish_date' => null,
    ];

    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        $select = "WITH stat as (
            SELECT responsible_id,
                   responsible_curator_id,
                   COUNT(*) as count,
                   SUM(estimate_in_minutes) as estimate_in_minutes,
                   MAX(planned_finish_date) as planned_finish_date
            FROM tasks
            WHERE tasks.created_at >= :from
              AND tasks.created_at <= :to
              AND tasks.status = 'FINISHED'
              AND estimate_in_minutes IS NOT NULL
            GROUP BY responsible_id, responsible_curator_id
        )
        SELECT
            users.id as id,
            users.fio as fio,
            users.curator_id as curator_id,
            curators.fio as curator_fio,
            CASE WHEN stat.count IS NULL THEN 0 ELSE stat.count END as count,
            CASE WHEN stat.estimate_in_minutes IS NULL THEN 0 ELSE (stat.estimate_in_minutes * 60) END as estimate_sum,
            CASE WHEN stat.estimate_in_minutes IS NULL THEN 0 ELSE CEIL(stat.estimate_in_minutes / 60) END as estimate_in_hour_sum,
            stat.planned_finish_date as planned_finish_date
        FROM users
             JOIN users as curators ON curators.id = users.curator_id
             LEFT JOIN stat ON stat.responsible_id = users.id AND stat.responsible_curator_id = users.curator_id";
        return $this->prepare(DB::select($select, [
            'from' => $this->filter->getFrom(),
            'to' => $this->filter->getTo()
        ]));
    }

    protected function sum(array $curator): array
    {
        return array_merge($curator, [
            'count' => $curator['persons']->sum('count'),
            'estimate_sum' => $curator['persons']->sum('estimate_sum'),
            'estimate_in_hour_sum' => ceil($curator['persons']->sum('estimate_sum') / (60 * 60)),
            'planned_finish_date' => $curator['persons']->max('planned_finish_date'),
        ]);
    }
}
