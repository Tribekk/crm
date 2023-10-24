<?php

namespace App\Models\Casts\SellingTask;

use App\Enums\SellingTaskTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastType extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = SellingTaskTypeEnum::class;
}
