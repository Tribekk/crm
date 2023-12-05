<?php

namespace App\Models\Casts\Entity;

use App\Enums\NegativeFactsEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastNegativeFacts extends AbstractCastEnum
{
    protected string $castClass = NegativeFactsEnum::class;
}
