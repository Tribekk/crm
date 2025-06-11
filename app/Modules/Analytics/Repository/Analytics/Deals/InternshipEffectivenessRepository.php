<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InternshipEffectivenessRepository
{
    protected string $select = "WITH effectiveness AS (SELECT manager.id,
               TO_CHAR(crm_deals.paid_for, 'YYYY-MM') as period,
               SUM(crm_deal_commissions.net_income) as net_income
            FROM crm_deals
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            JOIN users as manager ON manager.id = crm_deals.manager_user_id
            JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
            WHERE crm_deals.deleted_at IS NULL
                AND crm_states.name = 'PAID'
                AND crm_deal_commissions.budget_paid_for IS NOT NULL
                AND crm_deals.paid_for >= :from
                AND crm_deals.paid_for <= :to
            GROUP BY manager.id, TO_CHAR(crm_deals.paid_for, 'YYYY-MM')),

            term as (SELECT users.id,
                CASE WHEN TO_CHAR(users.date_employment, 'DD')::float > 15 THEN
                (
                    EXTRACT(MONTH FROM AGE(:to, TO_CHAR(users.date_employment, 'YYYY-MM-DD')::date))
                    + EXTRACT(YEAR FROM AGE(:to, TO_CHAR(users.date_employment, 'YYYY-MM-DD')::date)) * 12
                )
                ELSE
                (
                    EXTRACT(MONTH FROM AGE(:to, TO_CHAR(users.date_employment, 'YYYY-MM-DD')::date))
                    + EXTRACT(YEAR FROM AGE(:to, TO_CHAR(users.date_employment, 'YYYY-MM-DD')::date)) * 12
                ) + 1
                END AS months,
                (TO_CHAR(users.date_employment, 'DD')::float > 15) as has_incomplete_month
                FROM users
                WHERE users.date_employment IS NOT NULL)

            SELECT
                users.id,
                users.fio,
                term.months,
                term.has_incomplete_month,
                users.date_employment,
                effectiveness.period,
                effectiveness.net_income
            FROM users
            JOIN term ON term.id = users.id
            LEFT JOIN effectiveness ON effectiveness.id = users.id
            ORDER BY users.date_employment
            ";

    /**
     * @param FilterDTO $filter
     * @param SortDTO|null $sort
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $from = Carbon::parse($filter->getFrom())->addMonths(-11);
        $to = Carbon::parse($filter->getTo());
        $analytics = DB::select($this->select, [
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ]);

        $periods = [];
        while ($from < $to) {
            $periods[$from->format('Y-m')] = [
                'period' => $from->format('Y-m'),
                'title' => $from->format('m.Y'),
            ];
            $from->addMonth();
        }

        $result = collect($analytics)
            ->groupBy('id')
            ->map(fn($effectiveness) => $this->prepareManager($effectiveness, $to, $periods));
        if  (!is_null($sort) && !$sort->isEmpty()) {
            $result = $sort->isAscDirection()
                ? $result->sortBy($sort->getColumn())
                : $result->sortByDesc($sort->getColumn());
        }

        return [
            'periods' => array_values($periods),
            'managers' => $result->values()->toArray()
        ];
    }

    /**
     * @param        $effectiveness
     * @param Carbon $to
     * @param array  $periods
     *
     * @return array
     */
    private function prepareManager($effectiveness, Carbon $to, array $periods): array
    {
        $items = collect($effectiveness)
            ->filter(fn($income) => !empty($income->period))
            ->keyBy('period')
            ->map(function ($income) {
                return [
                    'period' => $income->period,
                    'netIncome' => $income->net_income,
                ];
            });
        $workingPeriods = $this->getManagerPeriods($effectiveness[0], $to);
        $month = (int)$effectiveness[0]->months;
        $unitePeriods = $this->unitePeriods($periods, $workingPeriods, $items->toArray());
        $stage2 = collect($unitePeriods)->slice(1, 2);
        $stage3 = collect($unitePeriods)->slice(2, 6);
        $stage4 = collect($unitePeriods)->slice(9, 3);
        return [
            'id' => $effectiveness[0]->id,
            'fio' => $effectiveness[0]->fio,
            'dateEmployment' => $effectiveness[0]->date_employment,
            'hasIncompleteMonth' => $effectiveness[0]->has_incomplete_month,
            'months' => $month,
            'items' => $unitePeriods,
            'netIncomeTotal' => $items->sum('net_income'),
            'netIncomeAvg' => $month !== 0 ? ($items->sum('net_income') / $month) : 0,
            'stage2' => $stage2->avg('netIncome'),
            'stage3' => $stage3->avg('netIncome'),
            'stage4' => $stage4->avg('netIncome'),
        ];
    }

    /**
     * @param        $manager
     * @param Carbon $to
     *
     * @return array
     */
    private function getManagerPeriods($manager, Carbon $to): array
    {
        $dateEmployment = Carbon::parse($manager->date_employment)->startOfMonth();
        $from = $manager->has_incomplete_month ? $dateEmployment->addMonth() : $dateEmployment;
        $periods = [];
        while ($from < $to) {
            $periods[$from->format('Y-m')] = [
                'period' => $from->format('Y-m'),
                'netIncome' => 0,
            ];
            $from->addMonth();
        }
        return $periods;
    }

    /**
     * @param array $periods
     * @param array $workingPeriods
     * @param array $items
     *
     * @return Collection
     */
    private function unitePeriods(array $periods, array $workingPeriods, array $items): Collection
    {
        $workingPeriods = array_merge($workingPeriods, $items);
        return collect($periods)->map(function ($period) use ($workingPeriods) {
            $item = $workingPeriods[$period['period']] ?? null;
            return [
                'period' => $period['period'],
                'title' => $period['title'],
                'netIncome' => $item['netIncome'] ?? 0,
                'isWorked' => !empty($item)
            ];
        });
    }
}
