<?php

namespace App\Service\Bid\Commission\Rates\Dto;

/**
 * Class AgentRateForCalcDto
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class AgentRateForCalcDto
{

    /** @var float Процент агента с превышения */
    public float $excessPercent = 0.0;
    public float $cashbackPercent = 0.0;

    /** @var float Процент КВ агента */
    public float $rewardPercent = 0.0;

    /**
     * @deprecated
     * @var float Процент интегратора
     */
    public float $integratorFactor = 0.0;
}
