<?php

namespace App\Modules\Personnel\Http\Repository;

use App\Modules\Personnel\Http\Repository\Dto\DepartmentIncomeDto;
use App\Modules\Personnel\Models\DepartmentIncome;
use App\Repository\BaseAbstract;

class DepartmentIncomeRepository extends BaseAbstract
{
    public function __construct(DepartmentIncome $departmentIncome)
    {
        parent::__construct($departmentIncome);
    }

    /**
     * @param DepartmentIncomeDto $dto
     *
     * @return void
     */
    public function updateOrCreateIncome(DepartmentIncomeDto $dto): void
    {
        DepartmentIncome::updateOrCreate([
            'department_id' => $dto->departmentId,
            'from' => $dto->from,
            'to' => $dto->to,
        ], [
            'department_id' => $dto->departmentId,
            'from' => $dto->from,
            'to' => $dto->to,
            'income' => $dto->income,
        ]);
    }

    /**
     * @param DepartmentIncomeDto $dto
     *
     * @return DepartmentIncome
     */
    public function updateOrCreateIncomePlan(DepartmentIncomeDto $dto): DepartmentIncome
    {
        return DepartmentIncome::updateOrCreate([
            'department_id' => $dto->departmentId,
            'from' => $dto->from,
            'to' => $dto->to,
        ], [
            'department_id' => $dto->departmentId,
            'from' => $dto->from,
            'to' => $dto->to,
            'income_plan' => $dto->incomePlan,
        ]);
    }
}
