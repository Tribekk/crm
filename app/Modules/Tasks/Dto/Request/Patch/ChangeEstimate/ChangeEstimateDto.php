<?php

namespace App\Modules\Tasks\Dto\Request\Patch\ChangeEstimate;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ChangeEstimateDto implements Arrayable
{
    use ArrayableDTO;

    public string $estimateString;
    public int $estimateInMinutes;
    public string $userId;
}
