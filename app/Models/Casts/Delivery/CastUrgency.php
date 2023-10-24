<?php

namespace App\Models\Casts\Delivery;

use App\Models\Casts\Contracts\AbstractCastEnum;
use App\Enums\DeliveryUrgencyEnum;

class CastUrgency extends AbstractCastEnum 
{
    protected string $castClass = DeliveryUrgencyEnum::class;
}
