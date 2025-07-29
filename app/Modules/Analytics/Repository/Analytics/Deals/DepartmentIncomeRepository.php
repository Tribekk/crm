<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class DepartmentIncomeRepository extends AbstractDealAnalyticsRepository
{
    protected array $totalFields = ['income', 'income_plan'];

    protected string $select = "SELECT
            personnel_department_income.*,
            users.fio,
            CASE WHEN personnel_department_income.income_plan IS NULL THEN null
                 WHEN personnel_department_income.income_plan = 0 THEN null
                 ELSE ROUND((1 - personnel_department_income.income::numeric / personnel_department_income.income_plan::numeric) * 100, 2)
            END as deviation
        FROM personnel_department_income
        JOIN departments ON departments.id = personnel_department_income.department_id
        JOIN users ON users.id = departments.leader_user_id
        WHERE \"from\" >= :from AND \"to\" <= :to
        ORDER BY \"from\" ";

    /**
     * @param FilterDTO $filter
     * @param SortDTO|null $sort
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $items = DB::select($this->select, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
        $items = collect($items)->groupBy('from')->map(function ($leaders) {
            $total = $this->getTotal($leaders);
            return [
                'from' => $leaders[0]->from,
                'to' => $leaders[0]->to,
                'items' => $leaders->keyBy('department_id'),
                'total' => array_merge($total, [
                    'deviation' => empty($total['income_plan'])
                        ? null
                        : round((1 - $total['income'] / $total['income_plan']) * 100, 2)
                ])
            ];
        });

        $total = collect(DB::select("SELECT personnel_department_income.department_id,
                users.fio,
                SUM(personnel_department_income.income) as income,
                SUM(personnel_department_income.income_plan) as income_plan,
                CASE WHEN SUM(personnel_department_income.income_plan) IS NULL THEN null
                     WHEN SUM(personnel_department_income.income_plan) = 0 THEN null
                     ELSE ROUND((1 - SUM(personnel_department_income.income)::numeric / SUM(personnel_department_income.income_plan)::numeric) * 100, 2)
                END as deviation
            FROM personnel_department_income
            JOIN departments ON departments.id = personnel_department_income.department_id
            JOIN users ON users.id = departments.leader_user_id
            WHERE \"from\" >= :from AND \"to\" <= :to
            GROUP BY personnel_department_income.department_id, users.fio", [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]))->keyBy('department_id');

        $sumTotal = $this->getTotal($total);
        return [
            'total' => [
                'items' => $total,
                'total' =>array_merge($sumTotal, [
                    'deviation' => empty($sumTotal['income_plan'])
                        ? null
                        : round((1 - $sumTotal['income'] / $sumTotal['income_plan']) * 100, 2)
                ])
            ],
            'items' => $items,
        ];
    }
}
