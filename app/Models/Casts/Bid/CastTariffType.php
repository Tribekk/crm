<?php

namespace App\Models\Casts\Bid;

use App\Enum\Commission\TariffTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastTariffType extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = TariffTypeEnum::class;

}
