<?php

namespace App\Modules\Analytics\Repository;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Tasks\Dto\Request\Create\CreateTaskDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType\ChangeTypeDto;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Repository\BaseAbstract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CreatedDealsRepository
{
    /**
     * @param FilterDTO $filter
     *
     * @return Collection
     */
    public function analytics(FilterDTO $filter): Collection
    {
        $result = DB::select("
SELECT users.id as user_id,
       users.fio as user_fio,
       departments.id as department_id,
       departments.title as department_title,
       deals.count as deals_count,
       deals.exec_sum as deals_exec_sum,
       deals.credit_sum as deals_credit_sum,
       deals.budget_company as deals_budget_company,
       deals_new_client.count as deals_new_client_count,
       deals_new_client.exec_sum as deals_new_client_exec_sum,
       deals_new_client.credit_sum as deals_new_client_credit_sum,
       deals_new_client.budget_company as deals_new_client_budget_company,
       deals_returned_client.count as deals_returned_client_count,
       deals_returned_client.exec_sum as deals_returned_client_exec_sum,
       deals_returned_client.credit_sum as deals_returned_client_credit_sum,
       deals_returned_client.budget_company as deals_returned_client_budget_company,
       deals_payment_performed.count as deals_payment_performed_count,
       deals_payment_performed.exec_sum as deals_payment_performed_exec_sum,
       deals_payment_performed.credit_sum as deals_payment_performed_credit_sum,
       deals_payment_performed.budget_company as deals_payment_performed_budget_company,
       deals_fz_44_615.count as deals_fz_44_615_count,
       deals_fz_44_615.exec_sum as deals_fz_44_615_exec_sum,
       deals_fz_44_615.credit_sum as deals_fz_44_615_credit_sum,
       deals_fz_44_615.budget_company as deals_fz_44_615_budget_company,
       deals_fz_223.count as deals_fz_223_count,
       deals_fz_223.exec_sum as deals_fz_223_exec_sum,
       deals_fz_223.credit_sum as deals_fz_223_credit_sum,
       deals_fz_223.budget_company as deals_fz_223_budget_company,
       deals_kbg.count as deals_kbg_count,
       deals_kbg.exec_sum as deals_kbg_exec_sum,
       deals_kbg.credit_sum as deals_kbg_credit_sum,
       deals_kbg.budget_company as deals_kbg_budget_company,
       deals_credit.count as deals_credit_count,
       deals_credit.exec_sum as deals_credit_exec_sum,
       deals_credit.credit_sum as deals_credit_credit_sum,
       deals_credit.budget_company as deals_credit_company,
       deals_tz.count as deals_tz_count,
       deals_tz.exec_sum as deals_tz_exec_sum,
       deals_tz.credit_sum as deals_tz_credit_sum,
       deals_tz.budget_company as deals_tz_budget_company,
       deals_agents.count as deals_agents_count,
       deals_agents.exec_sum as deals_agents_exec_sum,
       deals_agents.credit_sum as deals_agents_credit_sum,
       deals_agents.budget_company as deals_agents_budget_company,
       deals_direct.count as deals_direct_count,
       deals_direct.exec_sum as deals_direct_exec_sum,
       deals_direct.credit_sum as deals_direct_credit_sum,
       deals_direct.budget_company as deals_direct_budget_company,
       deals_entry.count as deals_entry_count,
       deals_entry.exec_sum as deals_entry_exec_sum,
       deals_entry.credit_sum as deals_entry_credit_sum,
       deals_entry.budget_company as deals_entry_budget_company,
       deals_cold_deal.count as deals_cold_deal_count,
       deals_cold_deal.exec_sum as deals_cold_deal_exec_sum,
       deals_cold_deal.credit_sum as deals_cold_deal_credit_sum,
       deals_cold_deal.budget_company as deals_cold_deal_budget_company,
       deals_recommendations.count as deals_recommendations_count,
       deals_recommendations.exec_sum as deals_recommendations_exec_sum,
       deals_recommendations.credit_sum as deals_recommendations_credit_sum,
       deals_recommendations.budget_company as deals_recommendations_budget_company
FROM users
JOIN departments ON departments.id = users.department_id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON crm_deals.manager_user_id = users.id
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals ON deals.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.client_type = 'NEW_CLIENT')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_new_client ON deals_new_client.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.client_type = 'RETURNED_CLIENT')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_returned_client ON deals_returned_client.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.client_type = 'PAYMENT_PERFORMED')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_payment_performed ON deals_payment_performed.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.product_type IN ('FZ_44', 'FZ_615'))
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_fz_44_615 ON deals_fz_44_615.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.product_type = 'FZ_223')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_fz_223 ON deals_fz_223.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.product_type = 'KBG')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_kbg ON deals_kbg.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.product_type = 'CREDIT')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_credit ON deals_credit.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.product_type = 'TZ')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_tz ON deals_tz.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.source_type = 'AGENTS')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_agents ON deals_agents.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.source_type = 'DIRECT')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_direct ON deals_direct.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.source_type = 'ENTRY')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_entry ON deals_entry.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.source_type = 'COLD_DIAL')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_cold_deal ON deals_cold_deal.user_id = users.id
LEFT JOIN (
    SELECT users.id as user_id, COUNT(crm_deals.id) as count, SUM(crm_deals.exec_sum) as exec_sum, SUM(crm_deals.credit_sum) as credit_sum, SUM(crm_deals.budget_company) as budget_company
    FROM users
    LEFT JOIN crm_deals ON (crm_deals.manager_user_id = users.id AND crm_deals.source_type = 'RECOMMENDATIONS')
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY users.id
) as deals_recommendations ON deals_recommendations.user_id = users.id", [
    'from' => $filter->getFrom(),
    'to' => $filter->getTo(),
        ]);
        return collect($result)->groupBy('department_id')->map(function ($items, $b) {
            return [
                'department' => $items->first()->department_title,
                'users' => $items
            ];
        })->values();
    }
}
