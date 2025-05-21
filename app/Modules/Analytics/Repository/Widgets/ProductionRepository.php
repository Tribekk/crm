<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User\UserProductionRate;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Service\User\UserProductionRateService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class ProductionRepository extends AbstractTasksRepository
{
    protected array $scheme = [
        'lead_time' => 0,
        'rate_time' => 0,
        'percent' => 0,
    ];

    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        $select = "WITH stat as (SELECT tasks.responsible_id as responsible_id,
                    tasks.responsible_curator_id as responsible_curator_id,
                    ROUND(SUM(tasks.estimate_in_minutes) / 60, 2) AS lead_time
                FROM tasks
                JOIN users ON users.id = tasks.responsible_id
                WHERE tasks.status = 'FINISHED'
                  AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                  AND tasks.finish_date >= :from
                  AND tasks.finish_date <= :to
                GROUP BY tasks.responsible_id, tasks.responsible_curator_id)

            SELECT
                users.id as id,
                users.fio as fio,
                curators.id as curator_id,
                curators.fio as curator_fio,
                stat.lead_time as lead_time
            FROM users
            JOIN positions ON positions.id = users.position_id
            LEFT JOIN stat ON stat.responsible_id = users.id
            LEFT JOIN users as curators ON curators.id = stat.responsible_curator_id
            WHERE (users.date_dismissal IS NULL OR users.date_dismissal > :from)
                AND (users.date_employment IS NULL OR users.date_employment <= :to)
                AND positions.is_analyst = TRUE
            ORDER BY curators.fio, users.fio";

        $result = DB::select($select, [
            'from' => $this->filter->getFrom(),
            'to' => $this->filter->getTo()
        ]);

        $from = Carbon::parse($this->filter->getFrom());
        $to = Carbon::parse($this->filter->getTo());

        $result = collect($result)->map(function ($row) use ($from, $to) {
            $leadTime = $row->lead_time;
            $rateTime = ProductionCalendarService::getCountWorkingDaysByUser($from, $to, $row->id) * Config::get('work-process.daily-rate-of-hours');
            $row->lead_time = $leadTime;
            $row->rate_time = $rateTime;
            $row->percent = round(empty($rateTime) ? 0 : ((($rateTime - $leadTime) / $rateTime) * 100), 2);
            return $row;
        })->toArray();

        return $this->prepare($result);
    }

    protected function sum(array $curator): array
    {
        $leadTime = $curator['persons']->sum('lead_time');
        $rateTime = $curator['persons']->sum('rate_time');
        return array_merge($curator, [
            'lead_time' => $leadTime,
            'rate_time' => $rateTime,
            'percent' => round(empty($rateTime) ? 0 : ((($rateTime - $leadTime) / $rateTime) * 100), 2)
        ]);
    }

    /**
     * @return array
     */
    private function getPeriods(): array
    {
        $from = Carbon::parse($this->filter->getFrom());
        $to = Carbon::parse($this->filter->getTo());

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
            ->getByUsersAndPeriod($userIds)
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
}
