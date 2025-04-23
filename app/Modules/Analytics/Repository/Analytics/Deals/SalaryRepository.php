<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Facades\DB;

class SalaryRepository
{
    protected string $select = "SELECT personnel_salary.user_id,
               users.fio,
               personnel_salary.salary,
               personnel_salary.advance,
               personnel_salary.advance_paid_for,
               personnel_salary.official_salary,
               personnel_salary.balance,
               personnel_salary.paid,
               personnel_salary.paid_for
        FROM personnel_salary
        JOIN users ON users.id = personnel_salary.user_id
        WHERE period = :from";

    /**
     * @param FilterDTO $filter
     * @param SortDTO|null $sort
     * @return array
     */
    public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array
    {
        $result = DB::select($this->select, [
            'from' => $filter->getFrom(),
        ]);
        return [
            'items' => $result
        ];
    }
}
