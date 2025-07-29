<?php

namespace App\Modules\Personnel\Http\Repository\Dto;

use Carbon\Carbon;

class DepartmentIncomeDto
{
    public ?float $incomePlan = null;
    public ?float $income = null;

    public function __construct(
        public string $departmentId,
        public Carbon $from,
        public Carbon $to
    )
    {
    }
}
