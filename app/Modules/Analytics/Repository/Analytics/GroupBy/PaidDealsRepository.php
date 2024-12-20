<?php

namespace App\Modules\Analytics\Repository\Analytics\GroupBy;

class PaidDealsRepository extends AbstractDealAnalyticsRepository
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
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to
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
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.client_type = 'NEW_CLIENT'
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
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.client_type = 'RETURNED_CLIENT'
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
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.client_type = 'PAYMENT_PERFORMED'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_fz_44_615 as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.product_type IN ('FZ_44', 'FZ_615')
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_fz_223 as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.product_type = 'FZ_223'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_kbg as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.product_type = 'KBG'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_credit as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.product_type = 'CREDIT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_tz as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.product_type = 'TZ'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_agents as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.source_type = 'AGENTS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_direct as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.source_type = 'DIRECT'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_entry as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.source_type = 'ENTRY'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_cold_deal as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.source_type = 'COLD_DIAL'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_ts as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.source_type = 'TS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_recommendations as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND crm_deals.source_type = 'RECOMMENDATIONS'
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_up_to_1_m as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 1000000)
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_up_to_10_m as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 1000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 10000000)
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_up_to_30_m as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 10000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 30000000)
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_up_to_50_m as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 30000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 50000000)
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
), deals_more_than_50_m as (
    SELECT (CASE WHEN crm_deals.manager_user_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.manager_user_id END) as manager_id,
           (CASE WHEN crm_deals.department_id IS NULL THEN '00000000-0000-0000-0000-000000000000'::uuid ELSE crm_deals.department_id END) as department_id,
           COUNT(crm_deals.id) as count,
           SUM(crm_deal_commissions.budget_company) as budget_company
    FROM crm_deals
    LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
    WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 50000000)
    GROUP BY crm_deals.manager_user_id, crm_deals.department_id
)";
}
