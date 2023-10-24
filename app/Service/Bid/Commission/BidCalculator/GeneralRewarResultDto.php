<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission\BidCalculator;

/**
 * Class AgentCommissionResultDto
 */
class GeneralRewarResultDto
{
    /** @var float Обшее превышение в рублях */
    public float $totalExcess = 0.0;

    /** @var float Общее превышение агента в рублях */
    public float $excess = 0.0;

    /** @var float КВ от базовой(банковской) комиссии */
    public float $basicReward = 0.0;

    /** @var float Итоговое КВ агента (с учетом превышения) */
    public float $finalReward = 0.0;

    /** @var float КВ по текущей заявке от итоговой суммы (если было понижение за счет себя) */
    public float $finalRewardPercent = 0.0;

    public float $amountToRefunded = 0.0;

    /** @var array<array-key, string> */
    public array $errors = [];


    public float $profit = 0.0;
}
