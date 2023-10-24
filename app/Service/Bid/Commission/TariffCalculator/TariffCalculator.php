<?php

namespace App\Service\Bid\Commission\TariffCalculator;

use App\Service\Bid\Commission\CommissionHelper;
use App\Service\Bid\Commission\Enums\TariffTypeEnum;
use App\Service\Bid\Commission\TariffCalculator\Dto\CalculationDataDto;

/**
 * Class TariffCalculator
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class TariffCalculator
{
    /**
     * @param CalculationDataDto $data
     * @return float
     */
    public function calc(CalculationDataDto $data): float
    {
        return match ($data->tariff->type->getValue()) {
            TariffTypeEnum::PPY => CommissionHelper::calculateCommissionYear($data->tariff->value, $data->sum, $data->period),
            TariffTypeEnum::PPA => $data->sum * $data->tariff->value / 100,
            default => $data->tariff->value,
        };
    }
}
