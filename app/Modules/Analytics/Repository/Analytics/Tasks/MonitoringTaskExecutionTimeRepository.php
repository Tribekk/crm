<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

class MonitoringTaskExecutionTimeRepository extends AbstractTaskRepository
{
    protected string $select = "SELECT
        tasks.id as id,
        crm_deals.id as deal_id,
        crm_deals.title as deal_title,
        crm_deals.company_id as company_id,
        entities.full_name,
        entities.inn,
        authors.fio as authors_fio,
        author_leaders.fio as author_leaders_fio,
        responsibles.fio as responsible_fio,
        responsible_curators.fio as responsible_curator_fio,
        task_types.id as task_types_id,
        task_types.title as task_types_title,
        tasks.estimate_in_minutes as estimate,
        tasks.created_at,
        tasks.responsible_date,
        tasks.start_date,
        tasks.finish_date,
        CASE
            WHEN (tasks.finish_date IS NULL OR tasks.start_date IS NULL)
                THEN 0
            ELSE
                ROUND((EXTRACT(EPOCH FROM (tasks.finish_date - tasks.start_date))) / 60)
        END as lead_time,
        CASE
            WHEN (EXTRACT(EPOCH FROM (tasks.finish_date - tasks.responsible_date)) / (60 * 60)) < 24
                THEN true
            ELSE false
        END as is_closed_24,
        CASE WHEN crm_states.name = 'PAID' THEN true ELSE false END as is_paid,
        CASE WHEN task_times.counted IS NULL THEN 0 ELSE ROUND(task_times.counted / 60) END as lead_time_fact,
        (SELECT ROUND(SUM(EXTRACT(EPOCH FROM(task_status_logs.finished_at - task_status_logs.started_at))) / 60)
            FROM task_status_logs
            WHERE task_status_logs.task_id = tasks.id AND task_status_logs.status = 'CHECK'
        ) AS check_time_fact,
        crm_deal_commissions.budget_company
    FROM tasks
    JOIN crm_deals ON crm_deals.id = tasks.taskable_id
    JOIN crm_states ON crm_states.id = crm_deals.state_id
    JOIN crm_companies ON crm_companies.id = crm_deals.company_id
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    JOIN entities ON entities.id = crm_companies.entity_id
    JOIN task_types ON task_types.id = tasks.type_id
    LEFT JOIN task_times ON task_times.task_id = tasks.id
    -- автор задачи и его руководитель
    JOIN users as authors ON authors.id = tasks.author_id
    LEFT JOIN departments as author_departments ON author_departments.id = authors.department_id
    LEFT JOIN users as author_leaders ON author_leaders.id = author_departments.leader_user_id
    -- исполнитель задачи и его куратор
    JOIN users as responsibles ON responsibles.id = tasks.responsible_id
    JOIN positions as responsible_positions ON responsible_positions.id = responsibles.position_id
    LEFT JOIN users as responsible_curators ON responsible_curators.id = tasks.responsible_curator_id
    WHERE crm_deals.deleted_at IS NULL
        AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
        AND tasks.status = 'FINISHED'
        AND tasks.finish_date >= :from
        AND tasks.finish_date <= :to
        AND (responsibles.date_dismissal IS NULL OR responsibles.date_dismissal > :from)
        AND (responsibles.date_employment IS NULL OR responsibles.date_employment <= :to)
        AND responsible_positions.is_analyst = TRUE
    ";

    /**
     * @return array
     */
    public function analytics(): array
    {
        $query = $this->select;
        $bindings = [
            'from' => $this->filter->getFrom(),
            'to' => $this->filter->getTo(),
        ];
        $query .= $this->managerFilterRaw();
        $query .= $this->leaderFilterRaw();
        $query .= $this->analyticFilterRaw();
        $query .= $this->curatorFilterRaw();

        if (!empty($this->filter->getSearch())) {
            $query .= " AND (entities.inn = :search
                OR entities.ogrn = :search
                OR entities.kpp = :search
                OR entities.short_name ILIKE :isearch
                OR entities.full_name ILIKE :isearch
            )";
            $bindings['search'] = $this->filter->getSearch();
            $bindings['isearch'] = $this->filter->getISearch();
        }

        $query = "SELECT * FROM ({$query}) as tasks " . $this->sort();

        return DB::select($query, $bindings);
    }
}
