<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

readonly class TasksPlanFactRepository
{
    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $select = "WITH stat as (
                    SELECT responsible_id,
                           responsible_curator_id,
                           SUM(tasks.estimate_in_minutes) * 60 as estimate,
                           SUM(task_times.counted) as counted
                    FROM tasks
                    LEFT JOIN task_times ON task_times.task_id = tasks.id
                    WHERE tasks.finish_date >= :from
                      AND tasks.finish_date <= :to
                      AND tasks.status = 'FINISHED'
                    GROUP BY responsible_id, responsible_curator_id
                )
                SELECT
                    users.id as id,
                    users.fio as fio,
                    users.curator_id as curator_id,
                    curators.fio as curator_fio,
                    CASE WHEN stat.estimate IS NULL THEN 0 ELSE stat.estimate END as estimate,
                    CASE WHEN stat.estimate IS NULL THEN 0 ELSE ROUND(stat.estimate::numeric / (60 * 60), 0) END as estimate_in_hours,
                    CASE WHEN stat.counted IS NULL THEN 0 ELSE stat.counted END as counted,
                    CASE WHEN stat.counted IS NULL THEN 0 ELSE ROUND(stat.counted::numeric / (60 * 60), 0) END as counted_in_hours,
                    CASE
                        WHEN stat.estimate IS NULL THEN 0
                        WHEN stat.estimate = 0 THEN 0
                        ELSE ROUND((stat.counted::numeric / stat.estimate::numeric) * 100, 2)
                    END as percent
                FROM users
                JOIN users as curators ON curators.id = users.curator_id
                LEFT JOIN stat ON stat.responsible_id = users.id AND stat.responsible_curator_id = users.curator_id";

        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $select .= " WHERE users.id IN ($managers) ";
        }

        return $this->prepare(
            DB::select($select, [
                'from' => $filter->getFrom(),
                'to' => $filter->getTo()
            ]),
            $filter->getUser()
        );
    }

    /**
     * @param array $result
     * @param User  $user
     *
     * @return array
     */
    private function prepare(array $result, User $user): array
    {
        return collect($result)->groupBy(['curator_id'])->map(function ($items) {
            $estimate = $items->sum('estimate');
            $counted = $items->sum('counted');
            return [
                'id' => $items[0]->curator_id,
                'fio' => $items[0]->curator_fio,
                'estimate' => $estimate,
                'estimate_in_hours' => round($estimate / (60 * 60), 0),
                'counted' => $counted,
                'counted_in_hours' => round($counted / (60 * 60), 0),
                'percent' => empty($estimate) ? 0 : round(($counted / $estimate) * 100),
                'people' => $items
            ];
        })->sort(function ($a, $b) use ($user) {
            return $a['id'] === $user->id ? -1
                : ($b['id'] === $user->id ? 1 : 0);
        })->values()->toArray();
    }
}
