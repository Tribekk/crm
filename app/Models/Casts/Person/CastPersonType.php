<?php

namespace App\Models\Casts\Person;

use App\Enums\PersonTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastPersonType extends AbstractCastEnum
{
    protected string $castClass = PersonTypeEnum::class;
}
