<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DealSalaryRepository
{
    public function getManagerSalaryByPeriod(Carbon $from, Carbon $to): array
    {
        return DB::select("WITH stat as ((SELECT crm_deals.manager_user_id,
                 crm_deal_commissions.income_manager_by_commission as income_manager -- ЗП Менеджера
            FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN departments ON departments.id = managers.department_id
            WHERE crm_deals.state = 'PAID'
              AND crm_deal_commissions.commission_payment_status = 'PAID'
              AND crm_deals.paid_for >= :from
              AND crm_deals.paid_for <= :to
              AND managers.is_blocked = FALSE
              AND positions.is_manager = TRUE)
            UNION
            (SELECT crm_deals.manager_user_id,
                 crm_deal_commissions.income_manager_by_budget as income_manager -- ЗП Менеджера
             FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            LEFT JOIN departments ON departments.id = managers.department_id
            WHERE crm_deals.state = 'PAID'
               AND crm_deal_commissions.budget_paid_for IS NOT NULL
               AND crm_deal_commissions.budget_paid_for >= :from
               AND crm_deal_commissions.budget_paid_for <= :to
               AND managers.is_blocked = FALSE
               AND positions.is_manager = TRUE))

            SELECT users.id,
                   CASE
                       WHEN SUM(stat.income_manager) IS NULL THEN 0
                       ELSE SUM(stat.income_manager)
                   END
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

    public function getManagerSalaryByPeriodAndUser(Carbon $from, Carbon $to, string $userId): float
    {
        $result = DB::select("SELECT ((SELECT SUM(crm_deal_commissions.income_manager_by_commission) as income_manager -- ЗП Менеджера
            FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN departments ON departments.id = managers.department_id
            WHERE crm_deals.state = 'PAID'
                AND crm_deal_commissions.commission_payment_status = 'PAID'
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND managers.is_blocked = FALSE
                AND managers.id = :userId
                AND positions.is_manager = TRUE) + (SELECT SUM(crm_deal_commissions.income_manager_by_budget) as income_manager -- ЗП Менеджера
            FROM crm_deals
            JOIN users as managers ON managers.id = crm_deals.manager_user_id
            JOIN positions ON positions.id = managers.position_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            LEFT JOIN departments ON departments.id = managers.department_id
            WHERE crm_deals.state = 'PAID'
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
