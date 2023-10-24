<?php

namespace App\Models\Casts\Person;

use App\Enums\PledgeTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastExtraPledgeType extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = PledgeTypeEnum::class;
}
