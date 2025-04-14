<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class CompletedTodayRepository extends AbstractTasksRepository
{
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
                users.id as responsible_id,
                users.fio as responsible_fio,
                users.curator_id as curator_id,
                curators.fio as curator_fio,
                stat_finished.count as count,
                stat_finished.time_spent_in_seconds as finished_estimate,
                round(stat_finished.time_spent_in_seconds / (60 * 60)) as finished_estimate_in_hour,
                stat.time_spent_in_seconds as estimate,
                round(stat.time_spent_in_seconds / (60 * 60)) as estimate_in_hour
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

    /**
     * @param Collection $result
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
                $timeSpentInSecondsByFinished = $responsible->sum('finished_estimate');
                $timeSpentInSeconds = $responsible->sum('estimate');
                return [
                    'id' => $curatorId,
                    'fio' => $this->curators[$curatorId]['fio'],
                    'persons' => $responsible,
                    'count' => $responsible->sum('count'),
                    'finished_estimate' => $timeSpentInSecondsByFinished,
                    'finished_estimate_in_hour' => round($timeSpentInSecondsByFinished / (60 * 60)),
                    'estimate' => $timeSpentInSeconds,
                    'estimate_in_hour' => round($timeSpentInSeconds / (60 * 60)),
                ];
            });
        $result = $this->prepareWithAllPersons($result->toArray());
        return $this->managersFilter($result);
    }

    /**
     * @param array $result
     *
     * @return Collection
     */
    private function prepareWithAllPersons(array $result): Collection
    {
        $curators = $this->getScheme();
        foreach ($result as $curatorId => $curator) {
            if (empty($curators[$curatorId])) {
                $curators[$curatorId] = $curator;
            }
            foreach ($curator['persons'] as $personId => $person) {
                $result[$curatorId]['persons'][$personId] = $person;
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
                    'count' => 0,
                    'finished_estimate' => 0,
                    'finished_estimate_in_hour' => 0,
                    'estimate' => 0,
                    'estimate_in_hour' => 0,
                ];
            });
            return [
                'id' => $curatorId,
                'fio' => $curator['fio'],
                'persons' => $persons,
                'count' => 0,
                'finished_estimate' => 0,
                'finished_estimate_in_hour' => 0,
                'estimate' => 0,
                'estimate_in_hour' => 0,
            ];
        });
    }
}
