<?php

namespace App\Service\Bid\Commission\Dto;

use App\Service\Bid\Commission\Enums\TariffTypeEnum;

/**
 *
 */
class TariffDto
{
    /**
     * @var TariffTypeEnum
     */
    public TariffTypeEnum $type;

    /**
     * @var float|null
     */
    public ?float $value = 0.0;
}
