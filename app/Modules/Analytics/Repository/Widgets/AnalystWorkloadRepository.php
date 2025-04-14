<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class AnalystWorkloadRepository extends AbstractTasksRepository
{
    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        $select = "SELECT tasks.id,
                   estimate_in_minutes,
                   responsible_id,
                   responsibles.fio as responsible_fio,
                   responsible_curator_id as curator_id,
                   planned_finish_date,
                   deals.id as deal_id
            FROM tasks
            JOIN crm_deals as deals ON deals.id = tasks.taskable_id AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            JOIN users as responsibles ON responsibles.id = tasks.responsible_id
            WHERE tasks.created_at >= :from
                AND tasks.created_at <= :to
                AND status != 'FINISHED'
                AND estimate_in_minutes IS NOT NULL ";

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
        $result = collect($result)->groupBy(['curator_id', 'responsible_id'])
            ->filter(function ($responsible, $curatorId) {
                return $this->curators[$curatorId] ?? null;
            })
            ->map(function ($responsible, $curatorId) {
                $responsible = $responsible->map(function ($tasks) {
                    return [
                        'id' => $tasks[0]->responsible_id,
                        'fio' => $tasks[0]->responsible_fio,
                        'task_count' => $tasks->count(),
                        'estimate_sum' => $tasks->sum('estimate_in_minutes') * 60,
                        'estimate_in_hour_sum' => round($tasks->sum('estimate_in_minutes') / 60, 0),
                        'planned_finish_date' => ($tasks->last())->planned_finish_date ?? null,
                        'tasks' => $tasks
                    ];
                });
                return [
                    'id' => $curatorId,
                    'fio' => $this->curators[$curatorId]['fio'],
                    'persons' => $responsible,
                    'task_count' => $responsible->sum('task_count'),
                    'estimate_sum' => $responsible->sum('estimate_sum'),
                    'estimate_in_hour_sum' => $responsible->sum('estimate_in_hour_sum'),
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
            foreach ($curator['persons'] as $personId => $person) {
                $curators[$curatorId]['persons'][$personId] = $person;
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
                    'task_count' => 0,
                    'estimate_sum' => 0,
                    'estimate_in_hour_sum' => 0,
                    'planned_finish_date' => null,
                    'tasks' => new Collection()
                ];
            });
            return [
                'id' => $curatorId,
                'fio' => $curator['fio'],
                'persons' => $persons,
                'task_count' => 0,
                'estimate_sum' => 0,
                'estimate_in_hour_sum' => 0,
            ];
        });
    }
}
