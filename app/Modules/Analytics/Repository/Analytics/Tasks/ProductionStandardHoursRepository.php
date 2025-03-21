<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Models\User\UserProductionRate;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Service\User\UserProductionRateService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductionStandardHoursRepository
{
    protected string $select = "WITH stat as (
        SELECT tasks.responsible_id as responsible_id,
           tasks.responsible_curator_id as curator_id,
           SUM(tasks_lead_times.lead_time) AS lead_time
        FROM tasks
        JOIN users ON users.id = tasks.responsible_id
        JOIN positions ON positions.id = users.position_id
        LEFT JOIN (
            SELECT tasks.id, SUM(task_times.counted) AS lead_time
            FROM tasks
            JOIN task_times ON task_times.task_id = tasks.id
            GROUP BY tasks.id
        ) as tasks_lead_times ON tasks_lead_times.id = tasks.id
        WHERE tasks.status = 'FINISHED'
          AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
          AND tasks.finish_date >= :from
          AND tasks.finish_date <= :to
          AND users.is_blocked = FALSE
          AND positions.is_analyst = TRUE
        GROUP BY tasks.responsible_id, tasks.responsible_curator_id)

    SELECT
        users.id as user_id,
        curators.fio as curator_fio,
        users.fio as user_fio,
        stat.lead_time as lead_time
    FROM users
    JOIN positions ON positions.id = users.position_id
    LEFT JOIN stat ON stat.responsible_id = users.id
    LEFT JOIN users as curators ON curators.id = stat.curator_id
    WHERE positions.is_analyst = TRUE AND users.is_blocked = FALSE
    ";

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {

        $result = DB::select($this->select, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);

        $periods = $this->getPeriods($filter);
        $userIds = collect($result)->pluck('user_id')->toArray();
        $rates = $this->calculateUserProductionRates($userIds, $periods);
        $workingDays = $this->getNumberWorkingDays($periods);

        return collect($result)->map(function ($item) use ($rates, $workingDays) {
            $leadTime = $item->lead_time ?? 0;
            $rateTime = round(($rates[$item->user_id] ?? 0) * 60 * 60);
            $rateTimeByDay = $rateTime / $workingDays;
            $deviation = $rateTime - $leadTime;
            return [
                'user_id' => $item->user_id,
                'user_fio' => $item->user_fio,
                'curator_fio' => $item->curator_fio,
                'lead_time' => $leadTime,
                'lead_time_in_hours' => round($leadTime / (60 * 60), 2),
                'rate_time' => $rateTime,
                'rate_time_in_hours' => round($rateTime / (60 * 60), 2),
                'rate_time_by_day' => round($rateTimeByDay),
                'rate_time_by_day_in_hours' => round($rateTimeByDay / (60 * 60), 2),
                'deviation' => $deviation,
                'deviation_in_hours' => round($deviation / (60 * 60), 2),
                'deviation_in_percent' => round(empty($rateTime) ? 0 : (($deviation / $rateTime) * 100), 2),
            ];
        })->toArray();
    }

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    private function getPeriods(FilterDTO $filter): array
    {
        $from = Carbon::parse($filter->getFrom());
        $to = Carbon::parse($filter->getTo());

        $periods = [];
        while ($from < $to) {
            $end = $from->clone()->endOfMonth();
            if ($end > $to) {
                $end = $to->clone();
            }
            $start = $from->clone();
            $periods[$start->year . '-' . $start->month] = [
                'percent' => ($end->diff($start)->days + 1) / $start->daysInMonth
            ];
            $from->addMonth()->startOfMonth();
        }

        return $periods;
    }

    /**
     * @param array $userIds
     * @param array $periods
     *
     * @return array
     */
    private function calculateUserProductionRates(array $userIds, array $periods): array
    {
        return (new UserProductionRateService())
            ->getByUsers($userIds)
            ->filter(function (UserProductionRate $rate) use ($periods) {
                return !empty($periods["{$rate->year}-{$rate->month}"]);
            })
            ->map(function (UserProductionRate $rate) use ($periods) {
                return [
                    'user_id' => $rate->user_id,
                    'value' => $rate->value * $periods["{$rate->year}-{$rate->month}"]['percent'],
                ];
            })
            ->groupBy('user_id')
            ->map(function ($rates) {
                return collect($rates)->sum('value');
            })
            ->toArray();
    }

    /**
     * Количество рабочих дней за период
     *
     * @param array $periods
     *
     * @return int
     */
    private function getNumberWorkingDays(array $periods): int
    {
        return collect(array_keys($periods))->sum(function (string $period) {
            $start = Carbon::create($period);
            return ProductionCalendarService::getNumberWorkingDays($start, $start->clone()->endOfMonth());
        });
    }

}
