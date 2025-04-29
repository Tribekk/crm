<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class SalaryRepository extends AbstractDealAnalyticsRepository
{
    protected array $totalFields = ['advance', 'balance', 'official_salary', 'paid', 'salary'];

    protected string $select = "SELECT personnel_salary.id,
            personnel_salary.period,
            personnel_salary.user_id,
            users.fio,
            personnel_salary.salary,
            personnel_salary.advance,
            personnel_salary.advance_paid_for,
            personnel_salary.official_salary,
            personnel_salary.balance,
            personnel_salary.paid,
            personnel_salary.paid_for,
            personnel_salary.type
        FROM personnel_salary
        JOIN users ON users.id = personnel_salary.user_id
        WHERE period = :from ";

    /**
     * @param FilterDTO $filter
     * @param SortDTO|null $sort
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $query = $this->select . $this->sort($sort);
        $items = DB::select($query, [
            'from' => $filter->getFrom(),
        ]);
        $items = collect($items)->groupBy('user_id');

        return [
            'items' => $items,
            'total' => $this->getTotal($items),
        ];
    }
}
