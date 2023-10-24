<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission\AgentCommission;

/**
 * Class AgentCalculator
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class AgentCalculator
{
    protected AgentCommissionResultDto $resultAgentCommission;

    /**
     * BasicCalculator constructor.
     */
    public function __construct(
        private AgentCalcDTO $args
    ) {
        $this->resultAgentCommission = new AgentCommissionResultDto();
    }

    /**
     * @return AgentCommissionResultDto
     */
    public function calculate(): AgentCommissionResultDto
    {
        /** Желаемая комиссия меньше тарифной */
        if ($this->args->finalCommission < $this->args->bankCommission) {
            $this->calcDowngrade();
        } else {
            $this->calcExcess();
        }

        $this->resultAgentCommission->finalReward = $this->resultAgentCommission->basicReward + $this->resultAgentCommission->excess;
        $this->resultAgentCommission->excessPercent = $this->args->excessPercent;

        return $this->resultAgentCommission;
    }

    /**
     * Расчет комиссии в случае снижения агентом суммы за свой счет ниже нетто ставки банка
     *
     * @return void
     */
    private function calcDowngrade(): void
    {
        /** Посчитываем итоговый процент КВ агента с учетом снижения*/
        $this->resultAgentCommission->finalRewardPercent = round($this->args->rewardPercent - (1 - $this->args->finalCommission / $this->args->bankCommission) * 100, 5);

        /** Если агент снизился ниже доступного ему КВ */
        $overDiff = $this->resultAgentCommission->finalRewardPercent < 0;

        if ($overDiff) {
            $minDeductionCommission = $this->args->bankCommission - $this->args->bankCommission * $this->args->rewardPercent / 100;
            $minDeductionCommissionStr = number_format($minDeductionCommission, 2, ',', ' ');
            $this->resultAgentCommission->errors[] = 'Желаемая комиссия должна быть больше или равна : ' . $minDeductionCommissionStr . ' ₽';
            $this->resultAgentCommission->finalReward = 0;
            $this->resultAgentCommission->finalRewardPercent = 0;
        } else {
            /** Если разница желаемой комиссии и тарифной меньше или ровна максимально допустимой */
            $totalReward = $this->args->bankCommission - ($this->args->bankCommission * $this->args->rewardPercent / 100);
            $this->resultAgentCommission->basicReward = $this->args->finalCommission - $totalReward;
            $this->resultAgentCommission->finalReward = $this->args->finalCommission - $totalReward;

            $maxRewardFormatted = number_format($this->resultAgentCommission->basicReward, 2, ',', ' ');
            $percentFormatted = number_format($this->resultAgentCommission->finalRewardPercent, 2, ',', ' ');

            $this->resultAgentCommission->errors[] = 'Ваша комиссия снижена на ' . round($this->args->rewardPercent - $this->resultAgentCommission->finalRewardPercent, 2) . '%';
            $this->resultAgentCommission->errors[] = "КВ по данной гарантии составит {$percentFormatted}% ({$maxRewardFormatted}₽)";
        }
    }

    /**
     * Расчет комиссии если не было понижения (Ставка не менялась либо было превышение)
     *
     * @return void
     */
    private function calcExcess(): void
    {
        $this->resultAgentCommission->finalRewardPercent = $this->args->rewardPercent;
        $this->resultAgentCommission->basicReward = ($this->args->bankCommission * $this->args->rewardPercent / 100);
        $this->resultAgentCommission->totalExcess = $this->args->finalCommission - $this->args->bankCommission;
        $this->resultAgentCommission->excess = $this->resultAgentCommission->totalExcess * $this->args->excessPercent / 100;
    }
}
