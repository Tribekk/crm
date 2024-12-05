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
    public function analyticsGroupByDepartments(FilterDTO $filter): Collection
    {
        $result = DB::select("
WITH deals as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_new_client as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'NEW_CLIENT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_returned_client as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'RETURNED_CLIENT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_payment_performed as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'PAYMENT_PERFORMED'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_fz_44_615 as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type IN ('FZ_44', 'FZ_615')
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_fz_223 as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'FZ_223'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_kbg as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'KBG'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_credit as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'CREDIT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_tz as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'TZ'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_agents as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'AGENTS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_direct as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'DIRECT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_entry as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'ENTRY'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_cold_deal as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'COLD_DIAL'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_ts as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'TS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_recommendations as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'RECOMMENDATIONS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
)
SELECT users.fio as manager,
       departments.title as department,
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
       deals_credit.budget_company as deals_credit_budget_company,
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
       deals_ts.count as deals_ts_count,
       deals_ts.exec_sum as deals_ts_exec_sum,
       deals_ts.credit_sum as deals_ts_credit_sum,
       deals_ts.budget_company as deals_ts_budget_company,
       deals_recommendations.count as deals_recommendations_count,
       deals_recommendations.exec_sum as deals_recommendations_exec_sum,
       deals_recommendations.credit_sum as deals_recommendations_credit_sum,
       deals_recommendations.budget_company as deals_recommendations_budget_company
FROM deals
LEFT JOIN departments ON departments.id = deals.department_id
LEFT JOIN users ON users.id = deals.manager_id
LEFT JOIN deals_new_client ON deals_new_client.manager_id = deals.manager_id AND deals_new_client.department_id = deals.department_id
LEFT JOIN deals_returned_client ON deals_returned_client.manager_id = deals.manager_id AND deals_returned_client.department_id = deals.department_id
LEFT JOIN deals_payment_performed ON deals_payment_performed.manager_id = deals.manager_id AND deals_payment_performed.department_id = deals.department_id
LEFT JOIN deals_fz_44_615 ON deals_fz_44_615.manager_id = deals.manager_id AND deals_fz_44_615.department_id = deals.department_id
LEFT JOIN deals_fz_223 ON deals_fz_223.manager_id = deals.manager_id AND deals_fz_223.department_id = deals.department_id
LEFT JOIN deals_kbg ON deals_kbg.manager_id = deals.manager_id AND deals_kbg.department_id = deals.department_id
LEFT JOIN deals_credit ON deals_credit.manager_id = deals.manager_id AND deals_credit.department_id = deals.department_id
LEFT JOIN deals_tz ON deals_tz.manager_id = deals.manager_id AND deals_tz.department_id = deals.department_id
LEFT JOIN deals_agents ON deals_agents.manager_id = deals.manager_id AND deals_agents.department_id = deals.department_id
LEFT JOIN deals_direct ON deals_direct.manager_id = deals.manager_id AND deals_direct.department_id = deals.department_id
LEFT JOIN deals_entry ON deals_entry.manager_id = deals.manager_id AND deals_entry.department_id = deals.department_id
LEFT JOIN deals_cold_deal ON deals_cold_deal.manager_id = deals.manager_id AND deals_cold_deal.department_id = deals.department_id
LEFT JOIN deals_ts ON deals_ts.manager_id = deals.manager_id AND deals_ts.department_id = deals.department_id
LEFT JOIN deals_recommendations ON deals_recommendations.manager_id = deals.manager_id AND deals_recommendations.department_id = deals.department_id", [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
        return collect($result)->groupBy('department')->map(function ($managers, $department) {
            return [
                'department' => $department,
                'managers' => $managers
            ];
        })->values();
    }

    /**
     * @param FilterDTO $filter
     *
     * @return mixed
     */
    public function analyticsTotal(FilterDTO $filter): mixed
    {
        $result = DB::select("
WITH deals as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_new_client as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'NEW_CLIENT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_returned_client as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'RETURNED_CLIENT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_payment_performed as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'PAYMENT_PERFORMED'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_fz_44_615 as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type IN ('FZ_44', 'FZ_615')
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_fz_223 as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'FZ_223'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_kbg as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'KBG'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_credit as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'CREDIT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_tz as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'TZ'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_agents as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'AGENTS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_direct as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'DIRECT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_entry as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'ENTRY'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_cold_deal as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'COLD_DIAL'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_ts as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'TS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_recommendations as (
    SELECT crm_deals.manager_user_id as manager_id,
           crm_deals.department_id as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deals.exec_sum) as exec_sum,
           SUM(crm_deals.credit_sum) as credit_sum,
           SUM(crm_deals.budget_company) as budget_company
    FROM crm_deals
    WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'RECOMMENDATIONS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
)
SELECT SUM(deals.count) as deals_count,
	SUM(deals.exec_sum) as deals_exec_sum,
	SUM(deals.credit_sum) as deals_credit_sum,
	SUM(deals.budget_company) as deals_budget_company,
	SUM(deals_new_client.count) as deals_new_client_count,
	SUM(deals_new_client.exec_sum) as deals_new_client_exec_sum,
	SUM(deals_new_client.credit_sum) as deals_new_client_credit_sum,
	SUM(deals_new_client.budget_company) as deals_new_client_budget_company,
	SUM(deals_returned_client.count) as deals_returned_client_count,
	SUM(deals_returned_client.exec_sum) as deals_returned_client_exec_sum,
	SUM(deals_returned_client.credit_sum) as deals_returned_client_credit_sum,
	SUM(deals_returned_client.budget_company) as deals_returned_client_budget_company,
	SUM(deals_payment_performed.count) as deals_payment_performed_count,
	SUM(deals_payment_performed.exec_sum) as deals_payment_performed_exec_sum,
	SUM(deals_payment_performed.credit_sum) as deals_payment_performed_credit_sum,
	SUM(deals_payment_performed.budget_company) as deals_payment_performed_budget_company,
	SUM(deals_fz_44_615.count) as deals_fz_44_615_count,
	SUM(deals_fz_44_615.exec_sum) as deals_fz_44_615_exec_sum,
	SUM(deals_fz_44_615.credit_sum) as deals_fz_44_615_credit_sum,
	SUM(deals_fz_44_615.budget_company) as deals_fz_44_615_budget_company,
	SUM(deals_fz_223.count) as deals_fz_223_count,
	SUM(deals_fz_223.exec_sum) as deals_fz_223_exec_sum,
	SUM(deals_fz_223.credit_sum) as deals_fz_223_credit_sum,
	SUM(deals_fz_223.budget_company) as deals_fz_223_budget_company,
	SUM(deals_kbg.count) as deals_kbg_count,
	SUM(deals_kbg.exec_sum) as deals_kbg_exec_sum,
	SUM(deals_kbg.credit_sum) as deals_kbg_credit_sum,
	SUM(deals_kbg.budget_company) as deals_kbg_budget_company,
	SUM(deals_credit.count) as deals_credit_count,
	SUM(deals_credit.exec_sum) as deals_credit_exec_sum,
	SUM(deals_credit.credit_sum) as deals_credit_credit_sum,
	SUM(deals_credit.budget_company) as deals_credit_budget_company,
	SUM(deals_tz.count) as deals_tz_count,
	SUM(deals_tz.exec_sum) as deals_tz_exec_sum,
	SUM(deals_tz.credit_sum) as deals_tz_credit_sum,
	SUM(deals_tz.budget_company) as deals_tz_budget_company,
	SUM(deals_agents.count) as deals_agents_count,
	SUM(deals_agents.exec_sum) as deals_agents_exec_sum,
	SUM(deals_agents.credit_sum) as deals_agents_credit_sum,
	SUM(deals_agents.budget_company) as deals_agents_budget_company,
	SUM(deals_direct.count) as deals_direct_count,
	SUM(deals_direct.exec_sum) as deals_direct_exec_sum,
	SUM(deals_direct.credit_sum) as deals_direct_credit_sum,
	SUM(deals_direct.budget_company) as deals_direct_budget_company,
	SUM(deals_entry.count) as deals_entry_count,
	SUM(deals_entry.exec_sum) as deals_entry_exec_sum,
	SUM(deals_entry.credit_sum) as deals_entry_credit_sum,
	SUM(deals_entry.budget_company) as deals_entry_budget_company,
	SUM(deals_cold_deal.count) as deals_cold_deal_count,
	SUM(deals_cold_deal.exec_sum) as deals_cold_deal_exec_sum,
	SUM(deals_cold_deal.credit_sum) as deals_cold_deal_credit_sum,
	SUM(deals_cold_deal.budget_company) as deals_cold_deal_budget_company,
	SUM(deals_ts.count) as deals_ts_count,
	SUM(deals_ts.exec_sum) as deals_ts_exec_sum,
	SUM(deals_ts.credit_sum) as deals_ts_credit_sum,
	SUM(deals_ts.budget_company) as deals_ts_budget_company,
	SUM(deals_recommendations.count) as deals_recommendations_count,
	SUM(deals_recommendations.exec_sum) as deals_recommendations_exec_sum,
	SUM(deals_recommendations.credit_sum) as deals_recommendations_credit_sum,
	SUM(deals_recommendations.budget_company) as deals_recommendations_budget_company
FROM deals
LEFT JOIN departments ON departments.id = deals.department_id
LEFT JOIN users ON users.id = deals.manager_id
LEFT JOIN deals_new_client ON deals_new_client.manager_id = deals.manager_id AND deals_new_client.department_id = deals.department_id
LEFT JOIN deals_returned_client ON deals_returned_client.manager_id = deals.manager_id AND deals_returned_client.department_id = deals.department_id
LEFT JOIN deals_payment_performed ON deals_payment_performed.manager_id = deals.manager_id AND deals_payment_performed.department_id = deals.department_id
LEFT JOIN deals_fz_44_615 ON deals_fz_44_615.manager_id = deals.manager_id AND deals_fz_44_615.department_id = deals.department_id
LEFT JOIN deals_fz_223 ON deals_fz_223.manager_id = deals.manager_id AND deals_fz_223.department_id = deals.department_id
LEFT JOIN deals_kbg ON deals_kbg.manager_id = deals.manager_id AND deals_kbg.department_id = deals.department_id
LEFT JOIN deals_credit ON deals_credit.manager_id = deals.manager_id AND deals_credit.department_id = deals.department_id
LEFT JOIN deals_tz ON deals_tz.manager_id = deals.manager_id AND deals_tz.department_id = deals.department_id
LEFT JOIN deals_agents ON deals_agents.manager_id = deals.manager_id AND deals_agents.department_id = deals.department_id
LEFT JOIN deals_direct ON deals_direct.manager_id = deals.manager_id AND deals_direct.department_id = deals.department_id
LEFT JOIN deals_entry ON deals_entry.manager_id = deals.manager_id AND deals_entry.department_id = deals.department_id
LEFT JOIN deals_cold_deal ON deals_cold_deal.manager_id = deals.manager_id AND deals_cold_deal.department_id = deals.department_id
LEFT JOIN deals_ts ON deals_ts.manager_id = deals.manager_id AND deals_ts.department_id = deals.department_id
LEFT JOIN deals_recommendations ON deals_recommendations.manager_id = deals.manager_id AND deals_recommendations.department_id = deals.department_id", [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
        return collect($result)->first();
    }
}
