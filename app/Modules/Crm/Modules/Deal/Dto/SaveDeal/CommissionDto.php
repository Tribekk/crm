<?php

namespace App\Modules\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CommissionDto implements Arrayable
{
    use ArrayableDTO;

    public ?float $rate = null;
    public ?float $commission = null;
    public ?string $commissionPaymentStatus = null;
    public ?float $budget = null;
    public ?string $budgetPaidFor = null;
}
