<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class ConversionOfSourceRepository extends GroupByDepartmentsRepository
{
    protected array $totalFields = [
        'deals_count',
        'deals_exec_sum',
        'deals_preliminary_budget',
        'paid_deals_count',
        'paid_deals_exec_sum',
        'paid_deals_preliminary_budget',
        'conversion_count',
        'conversion_exec_sum',
        'conversion_preliminary_budget',
    ];

    /**
     * @param FilterDTO    $filter
     * @param SortDTO|null $sort
     *
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $sources = $filter->getImplodePlatformTypes();
        $departments = $filter->getImplodeDepartments();

        $query = "WITH deals as (
                SELECT crm_deals.manager_user_id as manager_id,
                    crm_deals.department_id as department_id,
                    COUNT(crm_deals.id) as count,
                    SUM(crm_deals.exec_sum) as exec_sum,
                    SUM(crm_deals.preliminary_budget) as preliminary_budget
                FROM crm_deals
                JOIN (
                    SELECT deal_id FROM crm_deal_agents
                    JOIN agents ON agents.id = crm_deal_agents.agent_id
                    WHERE agents.platform IS NOT NULL ";
        if (!empty($filter->getPlatformTypes())) {
            $query .= "AND agents.platform IN ($sources) ";
        }
        $query .= "GROUP BY deal_id) as deal_agents ON deal_agents.deal_id = crm_deals.id ";

        $query .= "WHERE crm_deals.deleted_at IS NULL
                    AND crm_deals.created_at >= :from
                    AND crm_deals.created_at <= :to
                    AND crm_deals.manager_user_id IS NOT NULL
                    AND crm_deals.department_id IS NOT NULL ";
        if (!empty($filter->getDepartments())) {
            $query .= "AND crm_deals.department_id IN ($departments) ";
        }
        $query .= "GROUP BY crm_deals.manager_user_id, crm_deals.department_id
            ),

            paid_deals as (
                    SELECT crm_deals.manager_user_id as manager_id,
                        crm_deals.department_id as department_id,
                        COUNT(crm_deals.id) as count,
                        SUM(crm_deals.exec_sum) as exec_sum,
                        SUM(crm_deals.preliminary_budget) as preliminary_budget
                    FROM crm_deals
                    JOIN (
                    SELECT deal_id FROM crm_deal_agents
                    JOIN agents ON agents.id = crm_deal_agents.agent_id
                    WHERE agents.platform IS NOT NULL ";

        if (!empty($filter->getPlatformTypes())) {
            $query .= "AND agents.platform IN ($sources) ";
        }
        $query .= "GROUP BY deal_id) as deal_agents ON deal_agents.deal_id = crm_deals.id ";

        $query .= " JOIN crm_states ON crm_deals.state_id = crm_states.id
                    WHERE crm_deals.deleted_at IS NULL
                        AND crm_deals.created_at >= :from
                        AND crm_deals.created_at <= :to
                        AND crm_deals.manager_user_id IS NOT NULL
                        AND crm_deals.department_id IS NOT NULL ";
        if (!empty($filter->getDepartments())) {
            $query .= "AND crm_deals.department_id IN ($departments) ";
        }
        $query .= "AND crm_states.name = 'PAID'
                    GROUP BY crm_deals.manager_user_id, crm_deals.department_id)

           SELECT users.fio as title,
               users.id as id,
               departments.id as department_id,
               departments.title as department,
               deals.count as deals_count,
               deals.exec_sum as deals_exec_sum,
               deals.preliminary_budget as deals_preliminary_budget,
               paid_deals.count as paid_deals_count,
               paid_deals.exec_sum as paid_deals_exec_sum,
               paid_deals.preliminary_budget as paid_deals_preliminary_budget,
               CASE WHEN deals.count = 0 THEN 0
                    ELSE ROUND((paid_deals.count::numeric / deals.count::numeric) * 100, 2)
               END conversion_count,
               CASE WHEN deals.exec_sum = 0 THEN 0
                    ELSE ROUND((paid_deals.exec_sum::numeric / deals.exec_sum::numeric) * 100, 2)
               END conversion_exec_sum,
               CASE WHEN deals.preliminary_budget = 0 THEN 0
                    ELSE ROUND((paid_deals.preliminary_budget::numeric / deals.preliminary_budget::numeric) * 100, 2)
               END conversion_preliminary_budget
            FROM users
            JOIN departments ON departments.id = users.department_id
            JOIN deals ON users.id = deals.manager_id
            LEFT JOIN paid_deals ON users.id = paid_deals.manager_id";

        $result = DB::select($query, [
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

    /**
     * @param string $field
     * @param        $items
     *
     * @return int|float
     */
    protected function totalCalc(string $field, $items): int|float
    {
        return match ($field) {
            'conversion_count' => $this->conversionCountCalc($items),
            'conversion_exec_sum' => $this->conversionExecSumCalc($items),
            'conversion_preliminary_budget' => $this->conversionPreliminaryBudgetCalc($items),
            default => parent::totalCalc($field, $items),
        };
    }

    /**
     * Подсчет: Итоговая конверсия по количеству
     *
     * @param        $items
     *
     * @return float|int
     */
    private function conversionCountCalc($items): float|int
    {
        $dealCount = $this->totalCalc('deals_count', $items);
        if ($dealCount === 0) {
            return 0;
        }
        $dealsPaidCount = $this->totalCalc('paid_deals_count', $items);
        return round(100 * ($dealsPaidCount / $dealCount), 2);
    }

    /**
     * Подсчет: Итоговая конверсия по сумме БГ
     *
     * @param        $items
     *
     * @return float|int
     */
    private function conversionExecSumCalc($items): float|int
    {
        $dealExecSum = $this->totalCalc('deals_exec_sum', $items);
        if ($dealExecSum === 0) {
            return 0;
        }
        $dealsPaidExecSum = $this->totalCalc('paid_deals_exec_sum', $items);
        return round(100 * ($dealsPaidExecSum / $dealExecSum), 2);
    }

    /**
     * Подсчет: Итоговая конверсия по планируемому бюджету
     *
     * @param        $items
     *
     * @return float|int
     */
    private function conversionPreliminaryBudgetCalc($items): float|int
    {
        $dealExecSum = $this->totalCalc('deals_preliminary_budget', $items);
        if ($dealExecSum === 0) {
            return 0;
        }
        $dealsPaidExecSum = $this->totalCalc('paid_deals_preliminary_budget', $items);
        return round(100 * ($dealsPaidExecSum / $dealExecSum), 2);
    }
}
