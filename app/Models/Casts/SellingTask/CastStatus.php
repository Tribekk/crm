<?php

namespace App\Models\Casts\SellingTask;

use App\Enums\SellingTaskStatusEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastStatus extends AbstractCastEnum
{
    
    /**
     * @var string
     */
    protected string $castClass = SellingTaskStatusEnum::class;
}
