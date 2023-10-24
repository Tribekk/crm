<?php

namespace App\Models\Casts\Person;

use App\Enums\PledgeTypeEnum;
use App\Enums\TaxationSystemEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastTaxationSystem extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = TaxationSystemEnum::class;
}
