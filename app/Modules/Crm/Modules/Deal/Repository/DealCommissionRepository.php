<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DealCommissionRepository
{
    /**
     * Получить ЗП Менеджеров и доход, который они принесли за период
     *
     * @param Carbon $from
     * @param Carbon $to
     *
     * @return array
     */
    public function getCommissionByPeriodGroupByManager(Carbon $from, Carbon $to): array
    {
        return DB::select("WITH stat as ((SELECT crm_deals.manager_user_id,
                 crm_deal_commissions.income_by_commission as income,  -- Доход ФКЦ
                 crm_deal_commissions.income_manager_by_commission as income_manager -- ЗП Менеджера
            FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN departments ON departments.id = managers.department_id
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            WHERE crm_states.name = 'PAID'
              AND crm_deal_commissions.budget_paid_for IS NOT NULL
              AND crm_deals.paid_for >= :from
              AND crm_deals.paid_for <= :to
              AND managers.is_blocked = FALSE
              AND positions.is_manager = TRUE)
            UNION
            (SELECT crm_deals.manager_user_id,
                crm_deal_commissions.income_by_budget as income,  -- Доход ФКЦ
                crm_deal_commissions.income_manager_by_budget as income_manager -- ЗП Менеджера
            FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN departments ON departments.id = managers.department_id
            WHERE crm_states.name = 'PAID'
               AND crm_deal_commissions.budget_paid_for IS NOT NULL
               AND crm_deal_commissions.budget_paid_for >= :from
               AND crm_deal_commissions.budget_paid_for <= :to
               AND managers.is_blocked = FALSE
               AND positions.is_manager = TRUE))

            SELECT users.id,
               CASE
                   WHEN SUM(stat.income) IS NULL THEN 0
                   ELSE SUM(stat.income)
               END as income,
               CASE
                   WHEN SUM(stat.income_manager) IS NULL THEN 0
                   ELSE SUM(stat.income_manager)
               END as income_manager
            FROM users
            JOIN positions ON positions.id = users.position_id
            LEFT JOIN stat ON stat.manager_user_id = users.id
            WHERE users.is_blocked = FALSE
              AND positions.is_manager = TRUE
            GROUP BY users.id", [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
        ]);
    }

    /**
     * Получить доход отдела и руководителя отдела за период
     *
     * @param Carbon $from
     * @param Carbon $to
     *
     * @return array
     */
    public function getIncomeByPeriodGroupByLeader(Carbon $from, Carbon $to): array
    {
        return DB::select("SELECT incomes.leader_user_id,
                   SUM(incomes.income) as income
            FROM

            (SELECT departments.leader_user_id,
                   crm_deal_commissions.income_by_commission as income -- ЗП РОП
            FROM crm_deals
             JOIN users as managers ON managers.id = crm_deals.manager_user_id
             JOIN positions ON positions.id = managers.position_id
             JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
             JOIN departments ON departments.id = managers.department_id
             JOIN crm_states ON crm_states.id = crm_deals.state_id
            WHERE crm_states.name = 'PAID'
              AND crm_deal_commissions.budget_paid_for IS NOT NULL
              AND crm_deals.paid_for >= :from
              AND crm_deals.paid_for <= :to
              AND managers.is_blocked = FALSE
              AND positions.is_manager = TRUE

            UNION

            SELECT departments.leader_user_id,
                crm_deal_commissions.income_by_budget as income -- Доход
            FROM crm_deals
                JOIN users as managers ON managers.id = crm_deals.manager_user_id
                JOIN positions ON positions.id = managers.position_id
                JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
                JOIN crm_states ON crm_states.id = crm_deals.state_id
                LEFT JOIN departments ON departments.id = managers.department_id
            WHERE crm_states.name = 'PAID'
              AND crm_deal_commissions.budget_paid_for IS NOT NULL
              AND crm_deal_commissions.budget_paid_for >= :from
              AND crm_deal_commissions.budget_paid_for <= :to
              AND managers.is_blocked = FALSE
              AND positions.is_manager = TRUE) as incomes

            GROUP BY incomes.leader_user_id", [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
        ]);
    }

    /**
     * Получить доход, который принесли менеджеры, сгруппированный по периодам:
     * МЕНЕДЖЕР - ПЕРИОД - ДОХОД
     *
     * @return array
     */
    public function getCommissionGroupByPeriodAndManager(): array
    {
        return DB::select("SELECT manager_user_id, period, SUM(income) as income
            FROM ((SELECT crm_deals.id as id,
                        CONCAT(TO_CHAR(crm_deals.paid_for, 'YYYY-MM'), '-01') as period,
                        crm_deals.manager_user_id as manager_user_id,
                        crm_deal_commissions.income_by_commission as income -- Доход ФКЦ
                    FROM crm_deals
                    JOIN users as managers ON managers.id = crm_deals.manager_user_id
                    JOIN positions ON positions.id = managers.position_id
                    JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
                    JOIN departments ON departments.id = managers.department_id
                    JOIN crm_states ON crm_states.id = crm_deals.state_id
                    WHERE crm_states.name = 'PAID'
                        AND crm_deal_commissions.budget_paid_for IS NOT NULL
                        AND managers.is_blocked = FALSE
                        AND positions.is_manager = TRUE
                ) UNION (SELECT crm_deals.id as id,
                        CONCAT(TO_CHAR(crm_deal_commissions.budget_paid_for, 'YYYY-MM'), '-01') as period,
                        crm_deals.manager_user_id as manager_user_id,
                        crm_deal_commissions.income_by_budget as income -- Доход ФКЦ
                    FROM crm_deals
                        JOIN users as managers ON managers.id = crm_deals.manager_user_id
                        JOIN positions ON positions.id = managers.position_id
                        JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
                        JOIN crm_states ON crm_states.id = crm_deals.state_id
                        LEFT JOIN departments ON departments.id = managers.department_id
                    WHERE crm_states.name = 'PAID'
                        AND crm_deal_commissions.budget_paid_for IS NOT NULL
                        AND managers.is_blocked = FALSE
                        AND positions.is_manager = TRUE)) as comission
            GROUP BY manager_user_id, period ORDER BY period");
    }

    public function getManagerSalaryByPeriodAndUser(Carbon $from, Carbon $to, string $userId): float
    {
        $result = DB::select("SELECT ((SELECT SUM(crm_deal_commissions.income_manager_by_commission) as income_manager -- ЗП Менеджера
            FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN departments ON departments.id = managers.department_id
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            WHERE crm_states.name = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND managers.is_blocked = FALSE
                AND managers.id = :userId
                AND positions.is_manager = TRUE) + (SELECT SUM(crm_deal_commissions.income_manager_by_budget) as income_manager -- ЗП Менеджера
            FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN departments ON departments.id = managers.department_id
            WHERE crm_states.name = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND crm_deal_commissions.budget_paid_for >= :from
                AND crm_deal_commissions.budget_paid_for <= :to
                AND managers.is_blocked = FALSE
                AND managers.id = :userId
                AND positions.is_manager = TRUE)) as sum", [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
                'userId' => $userId,
        ]);
        return $result[0]->sum ?? 0.0;
    }
}
