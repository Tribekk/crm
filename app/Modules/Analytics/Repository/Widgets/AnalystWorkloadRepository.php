<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Repository\User\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class AnalystWorkloadRepository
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
        $select = "SELECT tasks.id,
                   estimate_in_minutes,
                   responsible_id,
                   responsible_curator_id,
                   planned_finish_date,
                   deals.id as deal_id
            FROM tasks
            JOIN crm_deals as deals ON deals.id = tasks.taskable_id AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            WHERE tasks.created_at >= :from
                AND tasks.created_at <= :to
                AND status != 'FINISHED'
                AND estimate_in_minutes IS NOT NULL
                AND planned_finish_date IS NOT NULL ";

        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $select .= " AND tasks.responsible_id IN ($managers) ";
        }

        $select .= "ORDER BY planned_finish_date";

        return $this->prepare(
            DB::select($select, [
                'from' => $filter->getFrom(),
                'to' => $filter->getTo()
            ]),
            $filter->getUser()
        );
    }

    private function prepare(array $result, User $user): array
    {
        $groupsResult = collect($result)->groupBy(['responsible_curator_id', 'responsible_id']);
        $curators = $this->userRepository->getAllCuratorWithPeople();
        $curators = collect($curators)->sort(function ($a, $b) use ($user) {
            return $a->id === $user->id ? -1
                : ($b->id === $user->id ? 1 : 0);
        });
        return $curators->map(function (User $curator) use ($groupsResult) {
            $curatorResult = $groupsResult[$curator->id] ?? new Collection();
            $people = collect($curator->curatorPeople)->map(function (User $user) use ($curatorResult) {
                $userResult = $curatorResult[$user->id] ?? new Collection();
                return [
                    'id' => $user->id,
                    'fio' => $user->fio,
                    'task_count' => $userResult->count(),
                    'estimate_sum' => $userResult->sum('estimate_in_minutes') * 60,
                    'estimate_in_hour_sum' => round($userResult->sum('estimate_in_minutes') / 60, 0),
                    'planned_finish_date' => ($userResult->last())->planned_finish_date ?? null,
                    'tasks' => $userResult
                ];
            });
            return [
                'id' => $curator->id,
                'fio' => $curator->fio,
                'people' => $people,
                'task_count' => $people->sum('task_count'),
                'estimate_sum' => $people->sum('estimate_sum'),
                'estimate_in_hour_sum' => $people->sum('estimate_in_hour_sum'),
            ];
        })->values()->toArray();
    }
}
