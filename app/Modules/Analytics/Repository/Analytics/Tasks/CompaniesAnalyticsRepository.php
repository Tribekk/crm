<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use Illuminate\Support\Facades\DB;

class CompaniesAnalyticsRepository extends AbstractTaskRepository
{
    protected array $totalFields = [];

    /**
     * @return array
     */
    public function analytics(): array
    {
        $leaderFilterRaw = $this->leaderFilterRaw();
        $managerFilterRaw = $this->managerFilterRaw();

        $query = "WITH stat as (SELECT crm_companies.id as company_id,
                   tasks.author_id,
                   tasks.author_leader_id,
                   SUM(task_times.counted) as counted,
                   CASE WHEN crm_states.name = 'PAID' THEN true
                   ELSE false END as is_paid
            FROM tasks
            JOIN task_times ON task_times.task_id = tasks.id
            JOIN crm_deals ON crm_deals.id = tasks.taskable_id
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            JOIN crm_companies ON crm_companies.id = crm_deals.company_id
            WHERE tasks.status = 'FINISHED'
                AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
                AND tasks.finish_date >= :from
                AND tasks.finish_date <= :to
                $leaderFilterRaw
                $managerFilterRaw
            GROUP BY crm_companies.id, crm_states.name, tasks.author_id, tasks.author_leader_id)

            SELECT crm_companies.id as company_id,
                   entities.inn,
                   entities.short_name,
                   leaders.fio as leader_fio,
                   managers.fio as manager_fio,
                   stat.counted as counted,
                   ROUND(stat.counted / 60) as counted_minutes,
                   stat.is_paid
            FROM stat
            JOIN crm_companies ON crm_companies.id = stat.company_id
            JOIN entities ON entities.id = crm_companies.entity_id
            JOIN users as managers ON managers.id = stat.author_id
            JOIN users as leaders ON leaders.id = stat.author_leader_id";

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
