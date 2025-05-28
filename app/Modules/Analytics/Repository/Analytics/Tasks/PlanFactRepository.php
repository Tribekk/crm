<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class PlanFactRepository
{
    protected string $select = "WITH stat as (
            SELECT tasks.responsible_id as responsible_id,
                COUNT(*) as count,
                ROUND(SUM(tasks.estimate_in_minutes::numeric) / 60, 2) AS estimate,
                ROUND(SUM(task_times.counted::numeric) / (60 * 60), 2) AS lead_time,
                ((SUM(tasks.estimate_in_minutes) * 60) - SUM(task_times.counted)) as deviation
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
            GROUP BY tasks.responsible_id)

        SELECT
            curators.id as curator_id,
            curators.fio as curator_fio,
            users.id as user_id,
            users.fio as user_fio,
            stat.count as count,
            stat.estimate as estimate,
            stat.lead_time as lead_time,
            stat.deviation as deviation,
            (stat.deviation / (60 * 60)) as deviation_in_hours,
            CASE WHEN stat.estimate != 0 THEN ROUND(((stat.lead_time * 100 / stat.estimate) - 100), 2) ELSE 0 END as deviation_percent,
            CASE WHEN stat.deviation > 0 THEN true ELSE false END as is_positive
        FROM users
        JOIN positions ON positions.id = users.position_id
        JOIN stat ON users.id = stat.responsible_id
        LEFT JOIN users as curators ON curators.id = users.curator_id
        WHERE (positions.is_analyst = TRUE OR positions.is_curator = TRUE)
            AND (users.date_dismissal IS NULL OR users.date_dismissal > :from)
            AND (users.date_employment IS NULL OR users.date_employment <= :to)
        ORDER BY curators.fio, users.fio
";

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO $sort): array
    {
        $query = "SELECT * FROM ({$this->select}) as tasks " . $this->sort($sort);
        return DB::select($query, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
    }

    /**
     * @param SortDTO|null $sort
     *
     * @return string
     */
    protected function sort(SortDTO|null $sort = null): string
    {
        return (is_null($sort) || $sort->isEmpty())
            ? ''
            : 'ORDER BY ' . $sort->getColumn() . ' ' . $sort->getDirection();
    }
}
