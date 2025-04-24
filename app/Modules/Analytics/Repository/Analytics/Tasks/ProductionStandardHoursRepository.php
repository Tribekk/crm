<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Models\User\UserProductionRate;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Service\User\UserProductionRateService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductionStandardHoursRepository
{
    protected string $select = "WITH stat as (
            SELECT tasks.responsible_id as responsible_id,
               SUM(tasks.estimate_in_minutes) * 60 AS lead_time
            FROM tasks
            JOIN users ON users.id = tasks.responsible_id
            JOIN positions ON positions.id = users.position_id
            WHERE tasks.status = 'FINISHED'
              AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
              AND tasks.finish_date >= :from
              AND tasks.finish_date <= :to
              AND users.is_blocked = FALSE
              AND positions.is_analyst = TRUE
            GROUP BY tasks.responsible_id)

        SELECT
            users.id as user_id,
            curators.fio as curator_fio,
            users.fio as user_fio,
            stat.lead_time as lead_time
        FROM users
        JOIN positions ON positions.id = users.position_id
        LEFT JOIN stat ON stat.responsible_id = users.id
        LEFT JOIN users as curators ON curators.id = users.curator_id
        WHERE positions.is_analyst = TRUE AND users.is_blocked = FALSE
        ORDER BY curators.fio, users.fio";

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

        $periods = $this->getPeriods($filter);
        $userIds = collect($result)->pluck('user_id')->toArray();
        $rates = $this->calculateUserProductionRates($userIds, $periods);
        $workingDays = $this->getNumberWorkingDays($periods);

        $result = collect($result)->map(function ($item) use ($rates, $workingDays) {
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
        });

        if ($sort->isAscDirection()) {
            $result = $result->sortBy($sort->getColumn());
        } else {
            $result = $result->sortByDesc($sort->getColumn());
        }

        return $result->values()->toArray();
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
