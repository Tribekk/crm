<?php

namespace App\Models\Casts\Delivery;

use App\Enums\DeliveryUrgencyEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastUrgency extends AbstractCastEnum
{
    protected string $castClass = DeliveryUrgencyEnum::class;
}
