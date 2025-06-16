<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Tasks24Repository extends AbstractTasksRepository
{
    protected array $scheme = [
        'closed_tasks_count' => 0,
        'closed_tasks_24_count' => 0,
        'percent' => 0,
    ];

    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        // responsible_curator_id
        $select = "WITH closed_tasks as (SELECT tasks.responsible_id as responsible_id,
                    tasks.responsible_curator_id as responsible_curator_id,
                    COUNT(*) as count
                FROM tasks
                WHERE tasks.status = 'FINISHED'
                    AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                    AND tasks.finish_date >= :from
                    AND tasks.finish_date <= :to
                GROUP BY tasks.responsible_id, tasks.responsible_curator_id
            ),

            closed_tasks_24 as (SELECT tasks.responsible_id as responsible_id,
                    tasks.responsible_curator_id as responsible_curator_id,
                    COUNT(*) as count
                FROM tasks
                WHERE tasks.status = 'FINISHED'
                    AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                    AND tasks.finish_date >= :from
                    AND tasks.finish_date <= :to
                    AND ((EXTRACT(EPOCH FROM (tasks.finish_date - tasks.responsible_date)) / (60 * 60))) < 24
                GROUP BY tasks.responsible_id, tasks.responsible_curator_id
            )

            SELECT
                users.id as id,
                users.fio as fio,
                curators.id as curator_id,
                curators.fio as curator_fio,
                closed_tasks.count as closed_tasks_count,
                closed_tasks_24.count as closed_tasks_24_count,
                CASE
                    WHEN closed_tasks.count = 0 THEN 0
                    ELSE ((closed_tasks_24.count * 100) / closed_tasks.count)
                END as percent

            FROM users
            JOIN positions ON positions.id = users.position_id
            LEFT JOIN closed_tasks ON closed_tasks.responsible_id = users.id
            LEFT JOIN closed_tasks_24 ON closed_tasks_24.responsible_id = users.id
            LEFT JOIN users as curators ON curators.id = closed_tasks.responsible_curator_id
            WHERE positions.is_analyst = TRUE
                AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
                AND (users.date_employment IS NULL OR users.date_employment <= :to)";

        return $this->prepare(
            DB::select($select, [
                'from' => $this->filter->getFrom(),
                'to' => $this->filter->getTo()
            ])
        );
    }

    protected function sum(array $curator): array
    {
        $count = $curator['persons']->sum('closed_tasks_count');
        $count24 = $curator['persons']->sum('closed_tasks_24_count');
        return array_merge($curator, [
            'closed_tasks_count' => $count,
            'closed_tasks_24_count' => $count24,
            'percent' => empty($count) ? 0 : round(($count24 * 100) / $count, 2),
        ]);
    }
}
