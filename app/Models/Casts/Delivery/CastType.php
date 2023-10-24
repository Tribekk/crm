<?php

namespace App\Models\Casts\Delivery;

use App\Models\Casts\Contracts\AbstractCastEnum;
use App\Enums\DeliveryTypeEnum;

class CastType extends AbstractCastEnum
{
    protected string $castClass = DeliveryTypeEnum::class;
}
