<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class TasksPlanFactRepository extends AbstractTasksRepository
{
    /**
     * @return Collection
     */
    public function analytics(): Collection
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

        return $this->prepare(
            DB::select($select, [
                'from' => $this->filter->getFrom(),
                'to' => $this->filter->getTo()
            ])
        );
    }

    /**
     * @param array $result
     *
     * @return Collection
     */
    private function prepare(array $result): Collection
    {

        $result = collect($result)->groupBy(['curator_id'])
            ->filter(function ($responsible, $curatorId) {
                return $this->curators[$curatorId] ?? null;
            })
            ->map(function ($responsible, $curatorId) {
                $estimate = $responsible->sum('estimate');
                $counted = $responsible->sum('counted');
                return [
                    'id' => $responsible[0]->curator_id,
                    'fio' => $responsible[0]->curator_fio,
                    'persons' => $responsible,
                    'estimate' => $estimate,
                    'estimate_in_hours' => round($estimate / (60 * 60), 0),
                    'counted' => $counted,
                    'counted_in_hours' => round($counted / (60 * 60), 0),
                    'percent' => empty($estimate) ? 0 : round(($counted / $estimate) * 100),
                ];
            });
        $result = $this->prepareWithAllPersons($result);
        return $this->managersFilter($result);
    }

    /**
     * @param Collection $result
     *
     * @return Collection
     */
    private function prepareWithAllPersons(Collection $result): Collection
    {
        $curators = $this->getScheme()->toArray();
        foreach ($result as $curatorId => $curator) {
            if (empty($curators[$curatorId])) {
                $curators[$curatorId] = $curator;
            }
            foreach ($curator['persons'] as $person) {
                $curators[$curatorId]['persons'][$person->id] = $person;
            }
        }
        return collect($curators);
    }

    private function getScheme(): Collection
    {
        return $this->curators->map(function ($curator, $curatorId) {
            $persons = $curator['persons']->map(function ($person, $personId) {
                return [
                    'id' => $personId,
                    'fio' => $person['fio'],
                    'estimate' => 0,
                    'estimate_in_hours' => 0,
                    'counted' => 0,
                    'counted_in_hours' => 0,
                    'percent' => 0,
                ];
            });
            return [
                'id' => $curatorId,
                'fio' => $curator['fio'],
                'persons' => $persons,
                'estimate' => 0,
                'estimate_in_hours' => 0,
                'counted' => 0,
                'counted_in_hours' => 0,
                'percent' => 0,
            ];
        });
    }
}
