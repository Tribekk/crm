<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Repository\User\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class TasksWithErrorsRepository extends AbstractTasksRepository
{
    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        $select = "WITH stat as (
                SELECT responsible_id,
                    responsible_curator_id,
                    COUNT(*) as count
                FROM tasks
                WHERE tasks.finish_date >= :from
                    AND tasks.finish_date <= :to
                    AND tasks.status = 'FINISHED'
                GROUP BY responsible_id, responsible_curator_id
            ), stat_with_errors as (
                SELECT responsible_id,
                       responsible_curator_id,
                       COUNT(*) as count
                FROM tasks
                WHERE tasks.finish_date >= :from
                    AND tasks.finish_date <= :to
                    AND tasks.has_error = TRUE
                    AND tasks.status = 'FINISHED'
                GROUP BY responsible_id, responsible_curator_id
            )
            SELECT
                users.id as id,
                users.fio as fio,
                users.curator_id as curator_id,
                curators.fio as curator_fio,
                CASE WHEN stat.count IS NULL THEN 0 ELSE stat.count END as count,
                CASE WHEN stat_with_errors.count IS NULL THEN 0 ELSE stat_with_errors.count END as with_errors_count,
                CASE
                    WHEN stat.count IS NULL THEN 0
                    WHEN stat.count = 0 THEN 0
                    ELSE ROUND((stat_with_errors.count::numeric / stat.count::numeric) * 100, 2)
                END as percent
            FROM users
            JOIN users as curators ON curators.id = users.curator_id
            LEFT JOIN stat_with_errors ON stat_with_errors.responsible_id = users.id AND stat_with_errors.responsible_curator_id = users.curator_id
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
                $count = $responsible->sum('count');
                $withErrorsCount = $responsible->sum('with_errors_count');
                return [
                    'id' => $responsible[0]->curator_id,
                    'fio' => $responsible[0]->curator_fio,
                    'persons' => $responsible,
                    'count' => $count,
                    'with_errors_count' => $withErrorsCount,
                    'percent' => empty($count) ? 0 : round(($withErrorsCount / $count) * 100),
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
                    'count' => 0,
                    'with_errors_count' => 0,
                    'percent' => 0,
                ];
            });
            return [
                'id' => $curatorId,
                'fio' => $curator['fio'],
                'persons' => $persons,
                'count' => 0,
                'with_errors_count' => 0,
                'percent' => 0,
            ];
        });
    }
}
