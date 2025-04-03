<?php

namespace App\Modules\Analytics\Repository\Widgets;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class AnalystWorkloadRepository extends AbstractTasksRepository
{
    /**
     * @return array
     */
    public function analytics(): array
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

        if (!empty($this->filter->getManagers())) {
            $managers = $this->filter->getImplodeManagers();
            $select .= " AND tasks.responsible_id IN ($managers) ";
        }

        $select .= "ORDER BY planned_finish_date, tasks.created_at";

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
     * @return array
     */
    private function prepare(array $result): array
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
                    'people' => $responsible,
                    'task_count' => $responsible->sum('task_count'),
                    'estimate_sum' => $responsible->sum('estimate_sum'),
                    'estimate_in_hour_sum' => $responsible->sum('estimate_in_hour_sum'),
                ];
            })->toArray();
        return $this->prepareWithAllPersons($result);
    }

    /**
     * @param array $result
     *
     * @return array
     */
    private function prepareWithAllPersons(array $result): array
    {
        foreach ($this->curators as $curatorId => $curator) {
            if (empty($result[$curatorId])) {
                $result[$curatorId] = [
                    'id' => $curatorId,
                    'fio' => $curator['fio'],
                    'people' => [],
                    'task_count' => 0,
                    'estimate_sum' => 0,
                    'estimate_in_hour_sum' => 0,
                ];
            }
            foreach ($curator['persons'] as $personId => $person) {
                if (empty($result[$curatorId]['people'][$personId] ?? [])) {
                    $result[$curatorId]['people'][$personId] = [
                        'id' => $personId,
                        'fio' => $person['fio'],
                        'task_count' => 0,
                        'estimate_sum' => 0,
                        'estimate_in_hour_sum' => 0,
                        'planned_finish_date' => null,
                        'tasks' => new Collection()
                    ];
                }
            }
        }
        return $result;
    }
}
