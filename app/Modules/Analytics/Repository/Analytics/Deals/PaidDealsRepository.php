<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

class PaidDealsRepository extends GroupByDepartmentsRepository
{
    protected string $selectWith = "WITH deals as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_new_client as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.client_type = 'NEW_CLIENT'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_returned_client as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.client_type = 'RETURNED_CLIENT'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_payment_performed as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum) as exec_sum,
                   SUM(crm_deals.credit_sum) as credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.client_type = 'PAYMENT_PERFORMED'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_fz_44_615 as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.product_type IN ('FZ_44', 'FZ_615')
                AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_fz_223 as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.product_type = 'FZ_223'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_kbg as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.product_type = 'KBG'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_credit as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.product_type = 'CREDIT'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_tz as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.product_type = 'TZ'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_agents as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.source_type = 'AGENTS'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_direct as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.source_type = 'DIRECT'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_entry as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.source_type = 'ENTRY'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_cold_deal as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.source_type = 'COLD_DIAL'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_ts as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.source_type = 'TS'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_recommendations as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND crm_deals.source_type = 'RECOMMENDATIONS'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_1_m as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 1000000)
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_10_m as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL AND crm_states.name = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 1000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 10000000)
                    AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_30_m as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL AND crm_states.name = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 10000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 30000000)
                    AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_up_to_50_m as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL AND crm_states.name = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 30000000) AND ((crm_deals.exec_sum + crm_deals.credit_sum) < 50000000)
                    AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_more_than_50_m as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL AND crm_states.name = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to AND ((crm_deals.exec_sum + crm_deals.credit_sum) >= 50000000)
                    AND crm_deals.manager_user_id IS NOT NULL AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        )";
}
