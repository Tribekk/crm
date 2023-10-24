<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission\AgentCommission;

/**
 * Class AgentCommissionResultDto
 */
class AgentCommissionResultDto
{
    /** @var float Обшее превышение в рублях */
    public float $totalExcess = 0.0;

    /** @var float Общее превышение агента в рублях */
    public float $excess = 0.0;

    /** @var float Процент превышения агента */
    public float $excessPercent = 0.0;

    /** @var float КВ от базовой(банковской) комиссии */
    public float $basicReward = 0.0;

    /** @var float Итоговое КВ агента (с учетом превышения) */
    public float $finalReward = 0.0;

    /** @var float КВ по текущей заявке от итоговой суммы (если было понижение за счет себя) */
    public float $finalRewardPercent = 0.0;

    /** @var array<array-key, string> */
    public array $errors = [];
}
