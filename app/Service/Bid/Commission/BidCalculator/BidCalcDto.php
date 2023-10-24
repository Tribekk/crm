<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission\BidCalculator;

use App\Service\Bid\Commission\Dto\TariffDto;

/**
 *
 */
final class BidCalcDto
{
    /** @var int Процент КВ агента */
    public int $rewardPercent = 0;

    /** @var int Процент от превышения */
    public int $excessPercent = 0;

    /** @var int Кол-во дней */
    public int $period = 0;

    /** @var int Сумма заявки */
    public float $sum;

    /** @var float Итоговая комиссия по заявке (сумма к оплате клиенту) */
    public float $finalCommission = 0.0;

    public TariffDto $tariff;

    /** @var float Нетто ставка банка */
    public float $nettoBankCommission = 0.0;

    /** @var float Нетто ставка банка с учетом доходности YoFin */
    public float $nettoBankCommissionWithYoFin = 0.0;
    public float $bruttoBankCommission = 0.0;

    /** @var float Нетто ставка банка */
    public float $yocoinUsed = 0.0;
}
