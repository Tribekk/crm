<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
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
            JOIN positions ON positions.id = users.position_id
            WHERE crm_deals.state = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
                AND users.is_blocked = FALSE
                AND positions.is_manager = TRUE
            GROUP BY users.id),

        three_months_stat as (SELECT users.id, SUM (crm_deal_commissions.income) as income
            FROM users
            JOIN crm_deals ON crm_deals.manager_user_id = users.id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN positions ON positions.id = users.position_id
            WHERE crm_deals.state = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND crm_deals.paid_for >= :threeMonthsFrom
                AND crm_deals.paid_for <= :threeMonthsTo
                AND users.is_blocked = FALSE
                AND positions.is_manager = TRUE
            GROUP BY users.id),

        half_year_stat as (SELECT users.id, SUM (crm_deal_commissions.net_income) as net_income
            FROM users
            JOIN crm_deals ON crm_deals.manager_user_id = users.id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN positions ON positions.id = users.position_id
            WHERE crm_deals.state = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND crm_deals.paid_for >= :halfYearFrom
                AND crm_deals.paid_for <= :halfYearTo
                AND users.is_blocked = FALSE
                AND positions.is_manager = TRUE
            GROUP BY users.id),

        stat as (SELECT users.id, SUM (crm_deal_commissions.net_income) as net_income
            FROM users
            JOIN crm_deals ON crm_deals.manager_user_id = users.id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN positions ON positions.id = users.position_id
            WHERE crm_deals.state = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND users.is_blocked = FALSE
                AND positions.is_manager = TRUE
            GROUP BY users.id),

        growing_stat as (SELECT users.id, SUM (crm_deal_commissions.net_income) as net_income
            FROM users
            JOIN crm_deals ON crm_deals.manager_user_id = users.id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            JOIN positions ON positions.id = users.position_id
            WHERE crm_deals.state = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND users.is_blocked = FALSE
                AND positions.is_manager = TRUE
                AND crm_deals.paid_for <= :to
            GROUP BY users.id)

        SELECT users.id,
               users.fio, -- МОП
               CASE WHEN month_stat.count IS NULL THEN 0 ELSE month_stat.count END as month_count, -- Общее кол-во сделок
               CASE WHEN month_stat.income IS NULL THEN 0 ELSE month_stat.income END as month_income, -- Выручка на компанию, руб.
               CASE WHEN three_months_stat.income IS NULL THEN 0 ELSE (three_months_stat.income / 3) END as avg_three_months_income, -- Средняя выручка за 3 мес., руб.
               stat.net_income as net_income,
               CASE
                    WHEN growing_stat.net_income > 0
                        THEN (5000000 - (growing_stat.net_income + users.balance))
                    ELSE (5000000 - users.balance)
               END as left_net_income, -- До вступления в банк, руб.
               CASE
                    WHEN month_stat.sum > 0
                        THEN (100 * month_stat.income / month_stat.sum)
                    ELSE 0
               END as percent, -- % по сделкам
               CASE
                    WHEN half_year_stat.net_income > 0
                        THEN half_year_stat.net_income
                    ELSE 0
               END as half_year_net_income -- Выручка на комп. за полугодие, руб.
        FROM users
        JOIN positions ON positions.id = users.position_id
        LEFT JOIN month_stat ON month_stat.id = users.id
        LEFT JOIN three_months_stat ON three_months_stat.id = users.id
        LEFT JOIN half_year_stat ON half_year_stat.id = users.id
        LEFT JOIN stat ON stat.id = users.id
        LEFT JOIN growing_stat ON growing_stat.id = users.id
        WHERE users.is_blocked = FALSE
            AND users.type = 'employee'
            AND users.is_leader = false
            AND positions.is_manager = TRUE
    ";

    /**
     * @param FilterDTO    $filter
     * @param SortDTO|null $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $from = Carbon::parse($filter->getFrom());
        return DB::select($this->select . $this->sort($sort), [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
            'threeMonthsFrom' => $from->clone()->addMonths(-2)->format('Y-m-d H:i:s'),
            'threeMonthsTo' => $filter->getTo(),
            'halfYearFrom' => $from->month >= 7 ? "{$from->year}-07-01 00:00:00" : "{$from->year}-01-01 00:00:00",
            'halfYearTo' => $from->month >= 7 ? "{$from->year}-12-31 23:59:59" : "{$from->year}-06-30 23:59:59",
        ]);
    }

    /**
     * @param SortDTO|null $sort
     *
     * @return string
     */
    protected function sort(SortDTO|null $sort = null): string
    {
        return (is_null($sort) || $sort->isEmpty())
            ? 'ORDER BY fio'
            : parent::sort($sort);
    }
}
