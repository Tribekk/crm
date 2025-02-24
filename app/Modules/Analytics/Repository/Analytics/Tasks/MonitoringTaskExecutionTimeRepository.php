<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

class MonitoringTaskExecutionTimeRepository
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
    tasks.estimate_in_minutes * 60 as estimate,
    tasks.created_at,
    tasks.responsible_date,
    tasks.start_date,
    tasks.finish_date,
    EXTRACT(EPOCH FROM (tasks.finish_date - tasks.start_date)) as lead_time,
    CASE WHEN crm_deals.state = 'PAID' THEN true ELSE false END as is_paid,
    (
        SELECT SUM(EXTRACT(EPOCH FROM(task_work_logs.finished_at - task_work_logs.started_at))) FROM task_work_logs WHERE task_work_logs.task_id = tasks.id
    ) AS lead_time_fact
FROM tasks
JOIN crm_deals ON crm_deals.id = tasks.taskable_id
JOIN crm_companies ON crm_companies.id = crm_deals.company_id
JOIN entities ON entities.id = crm_companies.entity_id
JOIN task_types ON task_types.id = tasks.type_id
-- автор задачи и его руководитель
JOIN users as authors ON authors.id = tasks.author_id
LEFT JOIN departments as author_departments ON author_departments.id = authors.department_id
LEFT JOIN users as author_leaders ON author_leaders.id = author_departments.leader_user_id
-- исполнитель задачи и его куратор
JOIN users as responsibles ON responsibles.id = tasks.responsible_id
LEFT JOIN users as responsible_curators ON responsible_curators.id = tasks.responsible_curator_id
WHERE tasks.taskable_type = 'App\Crm\Models\CrmDeal'
  AND tasks.status = 'FINISHED'
  AND tasks.created_at >= :from
  AND tasks.created_at <= :to
";

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $query = $this->select;
        $bindings = [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ];

        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            $query .= " AND tasks.author_id IN ($managers)";
        }
        if (!empty($filter->getLeaders())) {
            $leaders = $filter->getImplodeLeaders();
            $query .= " AND tasks.author_leader_id IN ($leaders)";
        }
        if (!empty($filter->getAnalytics())) {
            $analytics = $filter->getImplodeAnalytics();
            $query .= " AND tasks.responsible_id IN ($analytics)";
        }
        if (!empty($filter->getCurators())) {
            $curators = $filter->getImplodeCurators();
            $query .= " AND tasks.responsible_curator_id IN ($curators)";
        }
        if (!empty($filter->getSearch())) {
            $query .= " AND (entities.inn = :search
                OR entities.ogrn = :search
                OR entities.kpp = :search
                OR entities.short_name ILIKE :isearch
                OR entities.full_name ILIKE :isearch
            )";
            $bindings['search'] = $filter->getSearch();
            $bindings['isearch'] = $filter->getISearch();
        }

        return DB::select($query, $bindings);
    }
}
