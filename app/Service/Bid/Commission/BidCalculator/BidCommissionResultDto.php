<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission\BidCalculator;

use App\Service\Bid\Commission\AgentCommission\AgentCommissionResultDto;
use App\Service\Bid\Commission\Dto\TariffDto;

/**
 * Class BidCommissionResultDto
 */
class BidCommissionResultDto
{
    /** @var float Итоговая комиссия по заявке (сумма к оплате клиенту) */
    public float $finalCommission = 0.0;

    /** @var float Нетто ставка банка */
    public float $bankCommission = 0.0;

    /** @var TariffDto Тариф банка */
    public TariffDto $tariff;

    /** @var AgentCommissionResultDto Доход агента */
    public AgentCommissionResultDto $agentReward;

    /** @var GeneralRewarResultDto Наш доход */
    public GeneralRewarResultDto $generalReward;
}
