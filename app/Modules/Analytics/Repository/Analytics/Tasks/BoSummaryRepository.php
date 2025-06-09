<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use App\Modules\Personnel\Services\ProductionCalendarService;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BoSummaryRepository
{
    /**
     * Аналитика "Сводка БО"
     *
     * @param FilterDTO $filter
     * @param SortDTO   $sort
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO $sort): array
    {
        $from = Carbon::parse($filter->getFrom());
        $to = Carbon::parse($filter->getTo());

        // Аналитики БО
        $users = DB::table('users')
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->where(function (Builder $query) {
                $query->where('positions.is_analyst_bo', true)
                    ->orWhere('positions.is_curator_bo', true);
            })
            ->where('users.is_blocked', false)
            ->select('users.id as user_id', 'users.fio as user_fio')
            ->get();

        $userIds = $users->pluck('user_id')->toArray();

        // Время задачи
        $tasks = DB::table('tasks')
            ->join('task_times', 'task_times.task_id', '=', 'tasks.id')
            ->whereIn('tasks.responsible_id', $userIds)
            ->where('tasks.status', 'FINISHED')
            ->whereBetween('tasks.finish_date', [$from, $to])
            ->select(
                'tasks.responsible_id as user_id',
                DB::raw('count(tasks.id) as task_count'),
                DB::raw('SUM(task_times.counted) as total_counted_seconds')
            )
            ->groupBy('tasks.responsible_id')
            ->get()
            ->keyBy('user_id');

        // Собираемся с мыслями
        $result = $users->map(function ($user) use ($from, $to, $tasks) {
            $taskData = $tasks[$user->user_id] ?? null;
            $workedMinutes = $taskData ? round($taskData->total_counted_seconds / 60, 2) : 0;
            $taskCount = $taskData ? $taskData->task_count : 0;

            $rateHours = ProductionCalendarService::getCountWorkingDaysByUser($from, $to, $user->user_id)
                * Config::get('work-process.daily-rate-of-hours');

            $deviation = round(($rateHours * 60) - $workedMinutes);
            $deviationPercent = ($rateHours * 60) > 0
                ? round(($deviation / ($rateHours * 60)) * 100, 2)
                : 0;

            return [
                'user_id' => $user->user_id,
                'user_fio' => $user->user_fio,
                'task_count' => $taskCount,
                'worked_minutes' => $workedMinutes,
                'rate_hours' => $rateHours,
                'deviation' => $deviation * 60,
                'deviation_minutes' => $deviation,
                'deviation_percent' => $deviationPercent,
            ];
        });

        // Сортировка
        if ($sort->isAscDirection()) {
            $result = $result->sortBy($sort->getColumn());
        } else {
            $result = $result->sortByDesc($sort->getColumn());
        }

        return $result->values()->toArray();
    }
}
