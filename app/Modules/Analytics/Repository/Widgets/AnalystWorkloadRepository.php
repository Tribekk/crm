<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalystWorkloadRepository extends AbstractTasksRepository
{
    protected array $scheme = [
        'count' => 0,
        'estimate' => 0,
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
                   SUM(estimate_in_minutes) as estimate,
                   MAX(planned_finish_date) as planned_finish_date
            FROM tasks
            WHERE tasks.status != 'FINISHED'
              AND estimate_in_minutes IS NOT NULL
            GROUP BY responsible_id, responsible_curator_id
        )
        SELECT
            users.id as id,
            users.fio as fio,
            users.curator_id as curator_id,
            curators.fio as curator_fio,
            CASE WHEN stat.count IS NULL THEN 0 ELSE stat.count END as count,
            CASE WHEN stat.estimate IS NULL THEN 0 ELSE stat.estimate END as estimate,
            stat.planned_finish_date as planned_finish_date
        FROM users
             JOIN users as curators ON curators.id = users.curator_id
             LEFT JOIN stat ON stat.responsible_id = users.id AND stat.responsible_curator_id = users.curator_id";
        return $this->prepare(DB::select($select));
    }

    protected function sum(array $curator): array
    {
        return array_merge($curator, [
            'count' => $curator['persons']->sum('count'),
            'estimate' => $curator['persons']->sum('estimate'),
            'planned_finish_date' => $curator['persons']->max('planned_finish_date'),
        ]);
    }
}
