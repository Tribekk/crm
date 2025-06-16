<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use App\Modules\Personnel\Services\ProductionCalendarService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TaskSummaryRepository
{
    protected string $select = "WITH stat as (
            SELECT tasks.responsible_id as responsible_id,
                   SUM(tasks.estimate_in_minutes) AS estimate,
                   ROUND(SUM(task_times.counted::numeric) / 60, 2) AS actual_time,
                   COUNT(tasks.*) as count
            FROM tasks
                JOIN users ON users.id = tasks.responsible_id
                JOIN positions ON positions.id = users.position_id
                LEFT JOIN task_times ON task_times.task_id = tasks.id
            WHERE tasks.status = 'FINISHED'
                AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                AND tasks.finish_date >= :from
                AND tasks.finish_date <= :to
                AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
                AND (users.date_employment IS NULL OR users.date_employment <= :to)
                AND (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
            GROUP BY tasks.responsible_id),

        stat_with_errors as (
            SELECT responsible_id, COUNT(tasks.*) as count
            FROM tasks
            WHERE tasks.finish_date >= :from
            AND tasks.finish_date <= :to
            AND tasks.has_error = TRUE
            AND tasks.status = 'FINISHED'
              AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            GROUP BY responsible_id
        ),

        tasks_24 as (
            SELECT responsible_id, COUNT(tasks.*) as count
            FROM tasks
            JOIN users ON users.id = tasks.responsible_id
            JOIN positions ON positions.id = users.position_id
            WHERE tasks.status = 'FINISHED'
                AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                AND tasks.finish_date >= :from
                AND tasks.finish_date <= :to
                AND EXTRACT(EPOCH FROM (tasks.finish_date - tasks.responsible_date)) > 86400
                AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
                AND (users.date_employment IS NULL OR users.date_employment <= :to)
                AND (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
            GROUP BY tasks.responsible_id
        )

        SELECT
            users.id as id,
            users.fio as fio,
            curators.id as curator_id,
            curators.fio as curator_fio,
            stat.estimate as estimate,
            stat.actual_time as actual_time,
            CASE
                WHEN stat.estimate != 0 THEN ROUND(((stat.actual_time / stat.estimate) * 100) - 100, 2)
                ELSE 0
            END                                 as actual_estimate_percent,
            stat.count                          as count,
            COALESCE(stat_with_errors.count, 0) as count_with_errors,
            CASE
                WHEN stat.count != 0
                    THEN ROUND((((stat.count::numeric - stat_with_errors.count::numeric) / stat.count::numeric) * 100), 2)
                ELSE
                    0
            END as percent_without_errors,
            tasks_24.count as tasks_24_count
        FROM users
            JOIN positions ON positions.id = users.position_id
            JOIN users as curators ON curators.id = users.curator_id
            LEFT JOIN stat ON stat.responsible_id = users.id
            LEFT JOIN stat_with_errors ON stat_with_errors.responsible_id = users.id
            LEFT JOIN tasks_24 ON tasks_24.responsible_id = users.id
        WHERE (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
            AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
            AND (users.date_employment IS NULL OR users.date_employment <= :to)";

    /**
     * @param FilterDTO $filter
     * @param SortDTO   $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO $sort): array
    {
        $result = DB::select($this->select, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);

        $from = Carbon::parse($filter->getFrom());
        $to = Carbon::parse($filter->getTo());
        $startMonth = $from->clone()->startOfMonth();
        $endMonth = $to->clone()->endOfMonth();

        $result = collect($result)->map(function ($item) use ($from, $to, $startMonth, $endMonth) {
            // Норма часов за все месяцы за выбранный период
            $rateTimeByMonth = ProductionCalendarService::getCountWorkingDaysByUser($startMonth, $endMonth, $item->id) * Config::get('work-process.daily-rate-of-hours');
            // Норма часов за период с учетом табеля и производственного календаря
            $rateTimeByPeriod = ProductionCalendarService::getCountWorkingDaysByUser($from, $to, $item->id) * Config::get('work-process.daily-rate-of-hours');
            // Время, план
            $estimate = $item->estimate ?? 0;
            // Не хватает до нормы
            $deviation = $estimate - ($rateTimeByPeriod * 60);
            return array_merge((array)$item, [
                'id' => $item->id,
                'fio' => $item->fio,
                'curator_id' => $item->curator_id,
                'curator_fio' => $item->curator_fio,
                'rate_time_month' => $rateTimeByMonth,
                'deviation' => $deviation,
                'rate_time_period' => $rateTimeByPeriod,
                'estimate' => $estimate,
            ]);
        });

        // Сортируем аналитиков
        $result = $this->sort($result, $sort);

        $result = $result->groupBy('curator_id')->map(function ($persons) {
            $estimate = $persons->sum('estimate');
            $actualTime = round($persons->sum('actual_time'), 2);
            $count = $persons->sum('count');
            $countWithErrors = $persons->sum('count_with_errors');
            return [
                'id' => $persons->first()['curator_id'],
                'fio' => $persons->first()['curator_fio'],
                'rate_time_month' => $persons->sum('rate_time_month'),
                'deviation' => $persons->sum('deviation'),
                'rate_time_period' => $persons->sum('rate_time_period'),
                'estimate' => $estimate,
                'actual_time' => $actualTime,
                'actual_estimate_percent' => !empty($estimate)
                    ? round((($actualTime / $estimate) * 100) - 100, 2)
                    : 0,
                'count' => $count,
                'count_with_errors' => $countWithErrors,
                'percent_without_errors' => !empty($count)
                    ? round(((($count - $countWithErrors) / $count) * 100), 2)
                    : 0,
                'tasks_24_count' => $persons->sum('tasks_24_count'),
                'persons' => $persons,
            ];
        });

        // Сортируем кураторов
        $result = $this->sort($result, $sort);

        $estimate = $result->sum('estimate');
        $actualTime = round($result->sum('actual_time'), 2);
        $count = $result->sum('count');
        $countWithErrors = $result->sum('count_with_errors');
        return [
            'rate_time_month' => $result->sum('rate_time_month'),
            'deviation' => $result->sum('deviation'),
            'rate_time_period' => $result->sum('rate_time_period'),
            'estimate' => $estimate,
            'actual_time' => $actualTime,
            'actual_estimate_percent' => !empty($estimate)
                ? round((($actualTime / $estimate) * 100) - 100, 2)
                : 0,
            'count' => $count,
            'count_with_errors' => $countWithErrors,
            'percent_without_errors' => !empty($count)
                ? round(((($count - $countWithErrors) / $count) * 100), 2)
                : 0,
            'tasks_24_count' => $result->sum('tasks_24_count'),
            'items' => $result->values()->toArray(),
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ];
    }

    private function sort(Collection $result, SortDTO $sort): Collection
    {
        if ($sort->isEmpty()) {
            return $result;
        }
        return $sort->isAscDirection()
            ? $result->sortBy($sort->getColumn())
            : $result->sortByDesc($sort->getColumn());
    }
}
