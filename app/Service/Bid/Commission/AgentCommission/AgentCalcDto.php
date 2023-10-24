<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission\AgentCommission;

/**
 *
 */
final class AgentCalcDto
{
    /** @var int Процент КВ агента */
    public float $rewardPercent = 0;

    /** @var int Процент от превышения */
    public float $excessPercent = 0;

    /** @var float Итоговая комиссия по заявке (сумма к оплате клиенту) */
    public float $finalCommission = 0.0;

    /** @var float Нетто ставка банка */
    public float $bankCommission = 0.0;
}
