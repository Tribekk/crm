<?php

namespace App\Modules\Personnel\Http\Repository;

use App\Modules\Personnel\Http\Repository\Dto\SalaryDto;
use App\Modules\Personnel\Models\Salary;
use App\Repository\BaseAbstract;

class SalaryRepository extends BaseAbstract
{
    public function __construct(Salary $salary)
    {
        parent::__construct($salary);
    }

    public function getByUserAndPeriod(string $userId, string $period): ?Salary
    {
        return Salary::where('user_id', $userId)
            ->where('period', $period)
            ->first();
    }

    public function create(SalaryDto $dto): Salary
    {
        return Salary::create([
            'user_id' => $dto->userId,
            'period' => $dto->period,
            'salary' => $dto->salary,
            'advance' => $dto->advance,
            'advancePaidFor' => $dto->advancePaidFor,
            'officialSalary' => $dto->officialSalary,
            'balance' => $dto->balance,
            'paid' => $dto->paid,
            'paidFor' => $dto->paidFor,
            'type' => $dto->type,
            'income' => $dto->income,
        ]);
    }

    public function update(Salary $salary, SalaryDto $dto): Salary
    {
        $salary->type = $dto->type;
        $salary->income = $dto->income;
        $salary->salary = !is_null($dto->salary) ? $dto->salary : $salary->salary;
        $salary->advance = !is_null($dto->advance) ? $dto->advance : $salary->advance;
        $salary->advance_paid_for = !is_null($dto->advancePaidFor) ? $dto->advancePaidFor : $salary->advance_paid_for;
        $salary->official_salary = !is_null($dto->officialSalary) ? $dto->officialSalary : $salary->official_salary;
        $salary->balance = !is_null($dto->balance) ? $dto->balance : $salary->balance;
        $salary->paid = !is_null($dto->paid) ? $dto->paid : $salary->paid;
        $salary->paid_for = !is_null($dto->paidFor) ? $dto->paidFor : $salary->paid_for;
        $salary->paid_for = !is_null($dto->paidFor) ? $dto->paidFor : $salary->paid_for;
        $salary->save();
        return $salary;
    }
}
