<?php

namespace App\Models\Casts\Delivery;

use App\Models\Casts\Contracts\AbstractCastEnum;
use App\Enums\DeliveryStateEnum;

class CastState extends AbstractCastEnum 
{
    protected string $castClass = DeliveryStateEnum::class;
}
