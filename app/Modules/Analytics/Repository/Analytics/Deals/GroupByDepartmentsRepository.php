<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

class GroupByDepartmentsRepository extends AbstractDealAnalyticsRepository
{
    protected string $selectWith = "WITH deals as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_new_client as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'NEW_CLIENT'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_returned_client as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'RETURNED_CLIENT'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_payment_performed as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.client_type = 'PAYMENT_PERFORMED'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_fz_44_615 as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type IN ('FZ_44', 'FZ_615')
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_fz_223 as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'FZ_223'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_kbg as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'KBG'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_credit as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'CREDIT'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_tz as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.product_type = 'TZ'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_agents as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'AGENTS'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_direct as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'DIRECT'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_entry as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'ENTRY'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_cold_deal as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'COLD_DIAL'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_ts as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'TS'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_recommendations as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND crm_deals.source_type = 'RECOMMENDATIONS'
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_1_m as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 1000000)
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_10_m as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 1000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 10000000)
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_30_m as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 10000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 30000000)
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_50_m as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 30000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 50000000)
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_more_than_50_m as (
            SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
                   (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.created_at >= :from AND crm_deals.created_at <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 50000000)
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id)
    ";

    protected string $select = "SELECT users.fio as title,
            users.id as id,
            departments.id as department_id,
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
            deals_fz_44_615.budget_company as deals_fz_44_615_budget_company,
            deals_fz_223.count as deals_fz_223_count,
            deals_fz_223.budget_company as deals_fz_223_budget_company,
            deals_kbg.count as deals_kbg_count,
            deals_kbg.budget_company as deals_kbg_budget_company,
            deals_credit.count as deals_credit_count,
            deals_credit.budget_company as deals_credit_budget_company,
            deals_tz.count as deals_tz_count,
            deals_tz.budget_company as deals_tz_budget_company,
            deals_agents.count as deals_agents_count,
            deals_agents.budget_company as deals_agents_budget_company,
            deals_direct.count as deals_direct_count,
            deals_direct.budget_company as deals_direct_budget_company,
            deals_entry.count as deals_entry_count,
            deals_entry.budget_company as deals_entry_budget_company,
            deals_cold_deal.count as deals_cold_deal_count,
            deals_cold_deal.budget_company as deals_cold_deal_budget_company,
            deals_ts.count as deals_ts_count,
            deals_ts.budget_company as deals_ts_budget_company,
            deals_recommendations.count as deals_recommendations_count,
            deals_recommendations.budget_company as deals_recommendations_budget_company,
            deals_up_to_1_m.count as deals_up_to_1_m_count,
            deals_up_to_1_m.budget_company as deals_up_to_1_m_budget_company,
            deals_up_to_10_m.count as deals_up_to_10_m_count,
            deals_up_to_10_m.budget_company as deals_up_to_10_m_budget_company,
            deals_up_to_30_m.count as deals_up_to_30_m_count,
            deals_up_to_30_m.budget_company as deals_up_to_30_m_budget_company,
            deals_up_to_50_m.count as deals_up_to_50_m_count,
            deals_up_to_50_m.budget_company as deals_up_to_50_m_budget_company,
            deals_more_than_50_m.count as deals_more_than_50_m_count,
            deals_more_than_50_m.budget_company as deals_more_than_50_m_budget_company
        FROM deals
    ";

    protected string $join = "LEFT JOIN departments ON departments.id = deals.department_id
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
            LEFT JOIN deals_recommendations ON deals_recommendations.manager_id = deals.manager_id AND deals_recommendations.department_id = deals.department_id
            LEFT JOIN deals_up_to_1_m ON deals_up_to_1_m.manager_id = deals.manager_id AND deals_up_to_1_m.department_id = deals.department_id
            LEFT JOIN deals_up_to_10_m ON deals_up_to_10_m.manager_id = deals.manager_id AND deals_up_to_10_m.department_id = deals.department_id
            LEFT JOIN deals_up_to_30_m ON deals_up_to_30_m.manager_id = deals.manager_id AND deals_up_to_30_m.department_id = deals.department_id
            LEFT JOIN deals_up_to_50_m ON deals_up_to_50_m.manager_id = deals.manager_id AND deals_up_to_50_m.department_id = deals.department_id
            LEFT JOIN deals_more_than_50_m ON deals_more_than_50_m.manager_id = deals.manager_id AND deals_more_than_50_m.department_id = deals.department_id
    ";

    protected array $totalFields = [
        'deals_count',
        'deals_exec_sum',
        'deals_credit_sum',
        'deals_budget_company',
        'deals_new_client_count',
        'deals_new_client_exec_sum',
        'deals_new_client_credit_sum',
        'deals_new_client_budget_company',
        'deals_returned_client_count',
        'deals_returned_client_exec_sum',
        'deals_returned_client_credit_sum',
        'deals_returned_client_budget_company',
        'deals_payment_performed_count',
        'deals_payment_performed_exec_sum',
        'deals_payment_performed_credit_sum',
        'deals_payment_performed_budget_company',
        'deals_fz_44_615_count',
        'deals_fz_44_615_budget_company',
        'deals_fz_223_count',
        'deals_fz_223_budget_company',
        'deals_kbg_count',
        'deals_kbg_budget_company',
        'deals_credit_count',
        'deals_credit_budget_company',
        'deals_tz_count',
        'deals_tz_budget_company',
        'deals_agents_count',
        'deals_agents_budget_company',
        'deals_direct_count',
        'deals_direct_budget_company',
        'deals_entry_count',
        'deals_entry_budget_company',
        'deals_cold_deal_count',
        'deals_cold_deal_budget_company',
        'deals_ts_count',
        'deals_ts_budget_company',
        'deals_recommendations_count',
        'deals_recommendations_budget_company',
        'deals_up_to_1_m_count',
        'deals_up_to_1_m_budget_company',
        'deals_up_to_10_m_count',
        'deals_up_to_10_m_budget_company',
        'deals_up_to_30_m_count',
        'deals_up_to_30_m_budget_company',
        'deals_up_to_50_m_count',
        'deals_up_to_50_m_budget_company',
        'deals_more_than_50_m_count',
        'deals_more_than_50_m_budget_company',
    ];

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $result = DB::select("{$this->selectWith} {$this->select} {$this->join}", [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
        $departments = collect($result)->groupBy('department_id')->map(function ($managers, $departmentId) {
            return array_merge($this->getTotal($managers), [
                'id' => $departmentId,
                'title' => $managers[0]->department,
                'items' => $managers
            ]);
        })->values();
        return array_merge($this->getTotal($departments), [
            'items' => $departments
        ]);
    }
}
