<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Repository\User\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

readonly class CompletedTodayRepository
{
    public function __construct(private UserRepository $userRepository)
    {
    }

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $select = "WITH stat_finished as (
                        SELECT COUNT(*) as count,
                               responsible_id,
                               responsible_curator_id,
                               SUM(EXTRACT(EPOCH FROM(
                                   (CASE WHEN task_work_logs.finished_at IS NULL THEN now() ELSE task_work_logs.finished_at END) - task_work_logs.started_at
                               ))) AS time_spent_in_seconds
                        FROM tasks
                        LEFT JOIN task_work_logs ON task_work_logs.task_id = tasks.id
                        WHERE tasks.finish_date >= :from
                          AND tasks.finish_date <= :to
                          AND status = 'FINISHED'
                        GROUP BY responsible_id, responsible_curator_id
                    ),
                    stat as (
                        SELECT responsible_id,
                            responsible_curator_id,
                            SUM(EXTRACT(EPOCH FROM(
                                    (CASE WHEN task_work_logs.finished_at IS NULL THEN now() ELSE task_work_logs.finished_at END) - task_work_logs.started_at
                                ))) AS time_spent_in_seconds
                        FROM tasks
                              LEFT JOIN task_work_logs ON task_work_logs.task_id = tasks.id
                        WHERE status != 'FINISHED'
                        GROUP BY responsible_id, responsible_curator_id
                    )
                    SELECT
                        users.id as id,
                        users.fio as fio,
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

        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $select .= " WHERE users.id IN ($managers) ";
        }

        return $this->prepare(
            DB::select($select, [
                'from' => Carbon::now()->startOfDay()->format('Y-m-d H:i:s'),
                'to' => Carbon::now()->endOfDay()->format('Y-m-d H:i:s'),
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
            $timeSpentInSecondsByFinished = $items->sum('finished_estimate');
            $timeSpentInSeconds = $items->sum('estimate');
            return [
                'id' => $items[0]->curator_id,
                'fio' => $items[0]->curator_fio,
                'count' => $items->sum('count'),
                'finished_estimate' => $timeSpentInSecondsByFinished,
                'finished_estimate_in_hour' => round($timeSpentInSecondsByFinished / (60 * 60)),
                'estimate' => $timeSpentInSeconds,
                'estimate_in_hour' => round($timeSpentInSeconds / (60 * 60)),
                'people' => $items
            ];
        })->sort(function ($a, $b) use ($user) {
            return $a['id'] === $user->id ? -1
                : ($b['id'] === $user->id ? 1 : 0);
        })->values()->toArray();
    }
}
