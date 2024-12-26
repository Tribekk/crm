<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueAnalyticsRepository extends AbstractDealAnalyticsRepository
{
    protected string $select = "WITH month_stat as (SELECT users.id,
       COUNT(crm_deals.id) as count,
       SUM (crm_deal_commissions.income) as income,
       SUM (crm_deals.exec_sum + crm_deals.credit_sum) as sum
FROM users
JOIN crm_deals ON crm_deals.manager_user_id = users.id
JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
WHERE crm_deals.state = 'PAID'
  AND crm_deal_commissions.budget_payment_status = 'PAID'
  AND crm_deals.paid_for >= :from
  AND crm_deals.paid_for <= :to
GROUP BY users.id),
three_months_stat as (SELECT users.id, SUM (crm_deal_commissions.income) as income
FROM users
JOIN crm_deals ON crm_deals.manager_user_id = users.id
JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
WHERE crm_deals.state = 'PAID'
  AND crm_deal_commissions.budget_payment_status = 'PAID'
  AND crm_deals.paid_for >= :threeMonthsFrom
  AND crm_deals.paid_for <= :threeMonthsTo
GROUP BY users.id),
half_year_stat as (SELECT users.id, SUM (crm_deal_commissions.net_income) as net_income
FROM users
JOIN crm_deals ON crm_deals.manager_user_id = users.id
JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
WHERE crm_deals.state = 'PAID'
AND crm_deal_commissions.budget_payment_status = 'PAID'
  AND crm_deals.paid_for >= :halfYearFrom
  AND crm_deals.paid_for <= :halfYearTo
GROUP BY users.id),
stat as (SELECT users.id, SUM (crm_deal_commissions.net_income) as net_income
FROM users
JOIN crm_deals ON crm_deals.manager_user_id = users.id
JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
WHERE crm_deals.state = 'PAID'
AND crm_deal_commissions.budget_payment_status = 'PAID'
GROUP BY users.id)

SELECT users.id,
       users.fio,
       month_stat.count as month_count,
       month_stat.income as month_income,
       (three_months_stat.income / 3) as avg_three_months_income,
       stat.net_income as net_income,
       CASE WHEN stat.net_income > 0 THEN (5000000 - (stat.net_income + users.balance)) ELSE (5000000 - users.balance) END as left_net_income,
       CASE WHEN month_stat.sum > 0 THEN (100 * month_stat.income / month_stat.sum) ELSE 0 END as percent,
       CASE WHEN half_year_stat.net_income > 0 THEN half_year_stat.net_income ELSE 0 END as half_year_net_income
FROM users
LEFT JOIN month_stat ON month_stat.id = users.id
LEFT JOIN three_months_stat ON three_months_stat.id = users.id
LEFT JOIN half_year_stat ON half_year_stat.id = users.id
LEFT JOIN stat ON stat.id = users.id
WHERE users.is_blocked != true
  AND users.type = 'employee'
  AND users.is_leader = false
    ";

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        $from = Carbon::parse($filter->getFrom());
        return DB::select($this->select, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
            'threeMonthsFrom' => $from->addMonths(-2)->format('Y-m-d H:i:s'),
            'threeMonthsTo' => $filter->getTo(),
            'halfYearFrom' => $from->month >= 7 ? "{$from->year}-07-01 00:00:00" : "{$from->year}-01-01 00:00:00",
            'halfYearTo' => $from->month >= 7 ? "{$from->year}-12-31 23:59:59" : "{$from->year}-06-30 23:59:59",
        ]);
    }
}
