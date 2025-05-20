<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use App\Modules\Personnel\Services\ProductionCalendarService;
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
            ->where('positions.is_bo_analyst', true)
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
                DB::raw('count(tasks.id) as tasks_count'),
                DB::raw('SUM(task_times.counted) as total_counted_seconds')
            )
            ->groupBy('tasks.responsible_id')
            ->get()
            ->keyBy('user_id');

        // Собираемся с мыслями
        $result = $users->map(function ($user) use ($from, $to, $tasks) {
            $taskData = $tasks[$user->user_id] ?? null;
            $workedHours = $taskData ? round($taskData->total_counted_seconds / 3600, 2) : 0;
            $taskCount = $taskData ? $taskData->tasks_count : 0;

            $normHours = ProductionCalendarService::getCountWorkingDaysByUser($from, $to, $user->user_id)
                * Config::get('work-process.daily-rate-of-hours');

            $deviation = round($normHours - $workedHours, 2);
            $deviationPercent = $normHours > 0 ? round(($deviation / $normHours) * 100, 2) : 0;

            return [
                'user_id' => $user->user_id,
                'user_fio' => $user->user_fio,
                'tasks_count' => $taskCount,
                'worked_hours' => $workedHours,
                'norm_hours' => $normHours,
                'deviation' => $deviation,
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
