<?php

namespace App\Models\Casts\Delivery;

use App\Enums\DeliveryStateEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastState extends AbstractCastEnum
{
    protected string $castClass = DeliveryStateEnum::class;
}
