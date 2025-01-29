<?php

namespace App\Models\Casts\Delivery;

use App\Enums\DeliveryTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastType extends AbstractCastEnum
{
    protected string $castClass = DeliveryTypeEnum::class;
}
