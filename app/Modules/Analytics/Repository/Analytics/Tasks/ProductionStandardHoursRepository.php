<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Models\User\UserProductionRate;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Service\User\UserProductionRateService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class ProductionStandardHoursRepository
{
    protected string $select = "WITH stat as (
            SELECT tasks.responsible_id as responsible_id,
               SUM(tasks.estimate_in_minutes) AS lead_time
            FROM tasks
            JOIN users ON users.id = tasks.responsible_id
            JOIN positions ON positions.id = users.position_id
            WHERE tasks.status = 'FINISHED'
                AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                AND tasks.finish_date >= :from
                AND tasks.finish_date <= :to
                AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
                AND (users.date_employment IS NULL OR users.date_employment <= :to)
                AND (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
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
        WHERE (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
            AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
            AND (users.date_employment IS NULL OR users.date_employment <= :to)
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

        $from = Carbon::parse($filter->getFrom());
        $to = Carbon::parse($filter->getTo());

        $result = collect($result)->map(function ($item) use ($from, $to) {
            $rateTime = ProductionCalendarService::getCountWorkingDaysByUser($from, $to, $item->user_id) * Config::get('work-process.daily-rate-of-hours');
            $deviation = ($rateTime * 60) - ($item->lead_time ?? 0);
            return [
                'user_id' => $item->user_id,
                'user_fio' => $item->user_fio,
                'curator_fio' => $item->curator_fio,
                // Норма часов
                'rate_time_in_hours' => $rateTime,
                // Отработанное время
                'lead_time' => $item->lead_time,
                // Отклонение
                'deviation' => $deviation * 60,
                'deviation_in_minutes' => $deviation,
                'deviation_in_percent' => round(empty($rateTime) ? 0 : (($deviation / ($rateTime * 60)) * 100), 2),
            ];
        });

        if ($sort->isAscDirection()) {
            $result = $result->sortBy($sort->getColumn());
        } else {
            $result = $result->sortByDesc($sort->getColumn());
        }

        return $result->values()->toArray();
    }
}
