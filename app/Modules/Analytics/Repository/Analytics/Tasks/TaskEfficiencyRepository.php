<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use Illuminate\Support\Facades\DB;

class TaskEfficiencyRepository extends AbstractTaskRepository
{
    protected array $totalFields = [
        'deals_count', 'deals_paid_count', 'deals_work_count',
        'lead_time', 'lead_time_in_minutes', 'lead_time_paid', 'lead_time_paid_in_minutes',
        'lead_time_work', 'lead_time_work_in_minutes',
        'tasks_count'
    ];

    /**
     * @return array
     */
    public function analytics(): array
    {
        $leaderFilterRaw = $this->leaderFilterRaw();

        $query = "WITH stat as (
            SELECT
                author_id,
                COUNT(*) as tasks_count,
                COUNT(DISTINCT crm_deals.id) as deals_count,
                SUM(tasks_lead_times.lead_time) AS lead_time,
                SUM(tasks_lead_times_paid.lead_time) AS lead_time_paid,
                SUM(tasks_lead_times_work.lead_time) AS lead_time_work
            FROM tasks
            LEFT JOIN crm_deals ON crm_deals.id = tasks.taskable_id
            LEFT JOIN (
                SELECT crm_deals.* FROM crm_deals
                JOIN crm_states ON crm_states.id = crm_deals.state_id
                WHERE crm_states.name = 'PAID'
            ) as crm_deals_paid ON crm_deals_paid.id = tasks.taskable_id
            LEFT JOIN (
                SELECT tasks.id, SUM(task_times.counted) AS lead_time
                FROM tasks
                JOIN task_times ON task_times.task_id = tasks.id
                GROUP BY tasks.id
            ) as tasks_lead_times ON tasks_lead_times.id = tasks.id
            LEFT JOIN (
                SELECT tasks.id, SUM(task_times.counted) AS lead_time
                FROM tasks
                JOIN task_times ON task_times.task_id = tasks.id
                JOIN crm_deals AS crm_deals_paid ON crm_deals_paid.id = tasks.taskable_id
                JOIN crm_states ON crm_states.id = crm_deals_paid.state_id AND crm_states.name = 'PAID'
                GROUP BY tasks.id
            ) as tasks_lead_times_paid ON tasks_lead_times_paid.id = tasks.id
            LEFT JOIN (
                SELECT tasks.id, SUM(task_times.counted) AS lead_time
                FROM tasks
                JOIN task_times ON task_times.task_id = tasks.id
                JOIN crm_deals AS crm_deals_paid ON crm_deals_paid.id = tasks.taskable_id
                JOIN crm_states ON crm_states.id = crm_deals_paid.state_id AND crm_states.name != 'PAID'
                GROUP BY tasks.id
            ) as tasks_lead_times_work ON tasks_lead_times_work.id = tasks.id
            WHERE crm_deals.deleted_at IS NULL
                AND tasks.status = 'FINISHED'
                AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                AND tasks.finish_date >= :from
                AND tasks.finish_date <= :to
            $leaderFilterRaw
            GROUP BY author_id),

        stat_paid as (
            SELECT author_id, COUNT(DISTINCT crm_deals.id) as count
            FROM tasks
            JOIN crm_deals ON crm_deals.id = tasks.taskable_id
            JOIN crm_states ON crm_states.id = crm_deals.state_id AND crm_states.name = 'PAID'
            WHERE crm_deals.deleted_at IS NULL
                AND tasks.status = 'FINISHED'
                AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                AND tasks.finish_date >= :from
                AND tasks.finish_date <= :to
                $leaderFilterRaw
            GROUP BY author_id
        ),

        stat_work as (
            SELECT author_id, COUNT(DISTINCT crm_deals.id) as count
            FROM tasks
            JOIN crm_deals ON crm_deals.id = tasks.taskable_id
            JOIN crm_states ON crm_states.id = crm_deals.state_id AND crm_states.name = 'PAID'
            WHERE tasks.status = 'FINISHED'
                AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                AND tasks.finish_date >= :from
                AND tasks.finish_date <= :to
                $leaderFilterRaw
            GROUP BY author_id
        )

        SELECT leaders.fio as leader_fio,
               users.id as user_id,
               users.fio as user_fio,
               stat.tasks_count as tasks_count,
               stat.deals_count as deals_count,
               stat.lead_time as lead_time,
               ROUND(stat.lead_time::numeric / 60) as lead_time_in_minutes,
               stat_paid.count as deals_paid_count,
               stat.lead_time_paid as lead_time_paid,
               CASE WHEN stat.lead_time_paid IS NULL THEN 0
               ELSE ROUND(stat.lead_time_paid::numeric / 60) END as lead_time_paid_in_minutes,
               stat_work.count as deals_work_count,
               stat.lead_time_work as lead_time_work,
               ROUND(stat.lead_time_work::numeric / 60) as lead_time_work_in_minutes
        FROM users
        LEFT JOIN departments ON departments.id = users.department_id
        LEFT JOIN users as leaders ON leaders.id = departments.leader_user_id
        JOIN stat ON stat.author_id = users.id
        LEFT JOIN stat_paid ON stat_paid.author_id = users.id
        LEFT JOIN stat_work ON stat_work.author_id = users.id
        WHERE (users.date_dismissal IS NULL OR users.date_dismissal > :from)
            AND (users.date_employment IS NULL OR users.date_employment <= :to)
        ";

        $query = "SELECT * FROM ($query) as tasks " . $this->sort();

        $result = collect(DB::select($query, [
            'from' => $this->filter->getFrom(),
            'to' => $this->filter->getTo(),
        ]));

        return [
            'items' => $result,
            'total' => $this->getTotal($result)
        ];
    }
}
