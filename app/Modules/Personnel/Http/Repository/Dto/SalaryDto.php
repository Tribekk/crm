<?php

namespace App\Modules\Personnel\Http\Repository\Dto;

use App\Modules\Personnel\Enums\SalaryType;
use Carbon\Carbon;

class SalaryDto
{
    public float|null $salary = null;
    public float|null $fullTimeSalary = null;
    public float|null $advance = null;
    public string|null $advancePaidFor = null;
    public float|null $officialSalary = null;
    public float|null $balance = null;
    public float|null $paid = null;
    public string|null $paidFor = null;
    public float $income = 0;
    public float|null $incomeSum = null;
    public float|null $incomeAvg = null;
    public int|null $step = null;
    public SalaryType $type = SalaryType::PRODUCTION;

    public function __construct(
        public string $userId,
        public string $period
    )
    {
    }
}
