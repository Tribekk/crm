<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CompletedTodayRepository extends AbstractTasksRepository
{
    protected array $scheme = [
        'count' => 0,
        'finished_estimate' => 0,
        'estimate' => 0,
    ];

    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        $select = "WITH stat_finished as (
                SELECT COUNT(*) as count,
                       responsible_id,
                       responsible_curator_id,
                       SUM(task_times.counted) AS time_spent_in_seconds
                FROM tasks
                LEFT JOIN task_times ON task_times.task_id = tasks.id
                WHERE tasks.finish_date >= :from
                  AND tasks.finish_date <= :to
                  AND status = 'FINISHED'
                GROUP BY responsible_id, responsible_curator_id
            ),
            stat as (
                SELECT responsible_id,
                    responsible_curator_id,
                    SUM(task_times.counted) AS time_spent_in_seconds
                FROM tasks
                LEFT JOIN task_times ON task_times.task_id = tasks.id
                WHERE tasks.created_at >= :from
                  AND tasks.created_at <= :to
                GROUP BY responsible_id, responsible_curator_id
            )
            SELECT
                users.id as id,
                users.fio as fio,
                users.curator_id as curator_id,
                curators.fio as curator_fio,
                stat_finished.count as count,
                ROUND((stat_finished.time_spent_in_seconds / 60), 2) as finished_estimate,
                ROUND((stat.time_spent_in_seconds / 60), 2) as estimate
            FROM users
            JOIN users as curators ON curators.id = users.curator_id
            LEFT JOIN stat_finished ON stat_finished.responsible_id = users.id AND stat_finished.responsible_curator_id = users.curator_id
            LEFT JOIN stat ON stat.responsible_id = users.id AND stat.responsible_curator_id = users.curator_id";

        return $this->prepare(
            DB::select($select, [
                'from' => Carbon::now()->startOfDay()->format('Y-m-d H:i:s'),
                'to' => Carbon::now()->endOfDay()->format('Y-m-d H:i:s'),
            ])
        );
    }

    protected function sum(array $curator): array
    {
        return array_merge($curator, [
            'count' => $curator['persons']->sum('count'),
            'finished_estimate' => $curator['persons']->sum('finished_estimate'),
            'estimate' => $curator['persons']->sum('estimate'),
        ]);
    }
}
