<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

class EntrySourceTypeDealsRepository extends GroupByDepartmentsRepository
{
    protected string $selectWith = "WITH deals as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum + crm_deals.credit_sum) as exec_credit_sum
            FROM crm_deals
            WHERE crm_deals.deleted_at IS NULL
                AND source_type = 'ENTRY'
                AND client_type = 'NEW_CLIENT'
                AND created_at >= :from
                AND created_at <= :to
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_robot as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum + crm_deals.credit_sum) as exec_credit_sum
            FROM crm_deals
            WHERE crm_deals.deleted_at IS NULL
                AND source_type = 'ENTRY'
                AND client_type = 'NEW_CLIENT'
                AND created_at >= :from
                AND created_at <= :to
                AND source_channel = 'ROBOT'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_manager as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum + crm_deals.credit_sum) as exec_credit_sum
            FROM crm_deals
            WHERE crm_deals.deleted_at IS NULL
                AND source_type = 'ENTRY'
                AND client_type = 'NEW_CLIENT'
                AND created_at >= :from
                AND created_at <= :to
                AND source_channel = 'MANAGER'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_paid as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum + crm_deals.credit_sum) as exec_credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND source_type = 'ENTRY'
                AND client_type = 'NEW_CLIENT'
                AND paid_for >= :from
                AND paid_for <= :to
                AND crm_states.name = 'PAID'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_paid_new_returned_client as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum + crm_deals.credit_sum) as exec_credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND source_type = 'ENTRY'
                AND client_type = 'NEW_CLIENT'
                AND paid_for >= :from
                AND paid_for <= :to
                AND crm_states.name = 'PAID'
                AND client_type IN ('NEW_CLIENT', 'RETURNED_CLIENT')
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        ), deals_paid_payment_performed as (
            SELECT crm_deals.manager_user_id as manager_id,
                   crm_deals.department_id as department_id,
                   COUNT(crm_deals.id) as count,
                   SUM(crm_deals.exec_sum + crm_deals.credit_sum) as exec_credit_sum,
                   SUM(crm_deal_commissions.budget_company) as budget_company
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND source_type = 'ENTRY'
                AND client_type = 'NEW_CLIENT'
                AND paid_for >= :from
                AND paid_for <= :to
                AND crm_states.name = 'PAID'
                AND client_type = 'PAYMENT_PERFORMED'
                AND crm_deals.manager_user_id IS NOT NULL
                AND crm_deals.department_id IS NOT NULL
            GROUP BY crm_deals.manager_user_id, crm_deals.department_id
        )
    ";

    protected string $select = "SELECT users.fio as title,
            users.id as id,
            departments.id as department_id,
            departments.title as department,
            deals.count as deals_count,
            deals.exec_credit_sum as deals_exec_credit_sum,
            deals_robot.count as deals_robot_count,
            deals_robot.exec_credit_sum as deals_robot_exec_credit_sum,
            deals_manager.count as deals_manager_count,
            deals_manager.exec_credit_sum as deals_manager_exec_credit_sum,
            deals_paid.count as deals_paid_count,
            deals_paid.exec_credit_sum as deals_paid_exec_credit_sum,
            deals_paid.budget_company as deals_paid_budget_company,
            deals_paid_new_returned_client.count as deals_paid_new_returned_client_count,
            (CASE WHEN deals.count::FLOAT = 0 THEN 0 ELSE (100 * (deals_paid_new_returned_client.count::FLOAT / deals.count::FLOAT)) END) as deals_paid_new_returned_client_conversion,
            deals_paid_new_returned_client.exec_credit_sum as deals_paid_new_returned_client_exec_credit_sum,
            deals_paid_new_returned_client.budget_company as deals_paid_new_returned_client_budget_company,
            deals_paid_payment_performed.count as deals_paid_payment_performed_count,
            deals_paid_payment_performed.exec_credit_sum as deals_paid_payment_performed_exec_credit_sum,
            deals_paid_payment_performed.budget_company as deals_paid_payment_performed_budget_company
        FROM deals
    ";

    protected string $join = "LEFT JOIN departments ON departments.id = deals.department_id
        LEFT JOIN users ON users.id = deals.manager_id
        LEFT JOIN deals_robot ON deals_robot.manager_id = deals.manager_id AND deals_robot.department_id = deals.department_id
        LEFT JOIN deals_manager ON deals_manager.manager_id = deals.manager_id AND deals_manager.department_id = deals.department_id
        LEFT JOIN deals_paid ON deals_paid.manager_id = deals.manager_id AND deals_paid.department_id = deals.department_id
        LEFT JOIN deals_paid_new_returned_client ON deals_paid_new_returned_client.manager_id = deals.manager_id AND deals_paid_new_returned_client.department_id = deals.department_id
        LEFT JOIN deals_paid_payment_performed ON deals_paid_payment_performed.manager_id = deals.manager_id AND deals_paid_payment_performed.department_id = deals.department_id
    ";

    protected array $totalFields = [
        'deals_count',
        'deals_exec_credit_sum',
        'deals_robot_count',
        'deals_robot_exec_credit_sum',
        'deals_manager_count',
        'deals_manager_exec_credit_sum',
        'deals_paid_count',
        'deals_paid_exec_credit_sum',
        'deals_paid_budget_company',
        'deals_paid_new_returned_client_count',
        'deals_paid_new_returned_client_conversion',
        'deals_paid_new_returned_client_exec_credit_sum',
        'deals_paid_new_returned_client_budget_company',
        'deals_paid_payment_performed_count',
        'deals_paid_payment_performed_exec_credit_sum',
        'deals_paid_payment_performed_budget_company',
    ];

    /**
     * @param string $field
     * @param        $items
     *
     * @return int|float
     */
    protected function totalCalc(string $field, $items): int|float
    {
        return match ($field) {
            'deals_paid_new_returned_client_conversion' => $this->dealsPaidNewReturnedClientConversionCalc($items),
            default => parent::totalCalc($field, $items),
        };
    }

    /**
     * Подсчет: Выданные, Первичная выдача, конверсия
     *
     * @param        $items
     *
     * @return float|int
     */
    private function dealsPaidNewReturnedClientConversionCalc($items): float|int
    {
        $dealCount = $this->totalCalc('deals_count', $items);
        if ($dealCount === 0) {
            return 0;
        }
        $dealsPaidNewReturnedClientCount = $this->totalCalc('deals_paid_new_returned_client_count', $items);
        return (100 * ($dealsPaidNewReturnedClientCount / $dealCount));
    }
}
