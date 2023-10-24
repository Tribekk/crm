<?php

namespace App\Service\Bid\Commission\TariffCalculator\Dto;

use App\Enums\FzEnum;
use App\Enums\BidTypeEnum;
use App\Enums\ContractTypeEnum;
use App\Models\Base\Traits\ArrayableDTO;
use App\Service\Bid\Commission\Dto\TariffDto;
use Illuminate\Contracts\Support\Arrayable;

class CalculationDataDto implements Arrayable
{
    use ArrayableDTO;

    public float $sum;
    public int $period;
    public TariffDto $tariff;
}
