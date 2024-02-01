<?php

declare(strict_types=1);

namespace App\Service\Commission;

use App\Enum\Commission\TariffTypeEnum;
use App\Models\Bids\Commission;

/**
 * Class CommissionService
 *
 * @package App\Service\Bid
 */
class CommissionCalculateService
{
    private const TARIFF_VALUE = 2;
    private const TARIFF_TYPE = TariffTypeEnum::PPY;
    private const REWARD_PERCENT = 50;

    private Commission $commission;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(
        private readonly float $execSum,
        private readonly int   $days,
        ?Commission $commission = null
    )
    {
        if ($commission) {
            $this->commission = $commission;
            return;
        }
        $this->commission = new Commission();
        $this->commission->tariff_value = self::TARIFF_VALUE;
        $this->commission->tariff_type = self::TARIFF_TYPE;
        $this->commission->reward_percent = self::REWARD_PERCENT;
        $this->commission->final_reward_percent = self::REWARD_PERCENT;
    }

    /**
     * @param float $tariffValue
     *
     * @return self
     */
    public function setTariffValue(float $tariffValue): self
    {
        $this->commission->tariff_value = $tariffValue;
        $this->calculate();
        return $this;
    }

    /**
     * @param float $rewardPercent
     *
     * @return self
     */
    public function setRewardPercent(float $rewardPercent): self
    {
        $this->commission->reward_percent = $rewardPercent;
        $this->commission->final_reward_percent = $rewardPercent;
        $this->calculate();
        return $this;
    }

    /**
     * @return Commission
     */
    public function getCommission(): Commission
    {
        return $this->commission;
    }

    /**
     * @return self
     */
    public function calculate(): self
    {
        $this->calculateFinalCommission();
        $this->calculateFinalReward();
        $this->calculateBasicCommission();
        return $this;
    }

    /**
     *
     * @return void
     */
    private function calculateFinalCommission(): void
    {
        $daysAmount = 365 + ((int)date("L"));
        $percent = ($this->commission->tariff_value / $daysAmount) * $this->days;
        $this->commission->basic_commission = round(($this->execSum * $percent) / 100, 2);
        $this->commission->final_commission = $this->commission->basic_commission;
    }

    /**
     *
     * @return void
     */
    private function calculateFinalReward(): void
    {
        $this->commission->reward_value =
            round(($this->commission->final_commission * $this->commission->final_reward_percent) / 100, 2);
        $this->commission->final_reward = $this->commission->reward_value;
    }

    /**
     *
     * @return void
     */
    private function calculateBasicCommission(): void
    {
        $this->commission->bank_commission = $this->commission->basic_commission - $this->commission->final_reward;
    }
}
