<?php

declare(strict_types=1);

namespace App\Service\BidOffer;

use App\Enums\Commission\TariffTypeEnum;
use App\Models\Bids\BidOffer;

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

    private BidOffer $bidOffers;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(
        private readonly float $execSum,
        private readonly int   $days,
        ?BidOffer $bidOffers = null
    )
    {
        if ($bidOffers) {
            $this->bidOffers = $bidOffers;
            return;
        }
        $this->bidOffers = new BidOffer();
        $this->bidOffers->tariff_type = self::TARIFF_TYPE;
        $this->bidOffers->tariff_value = self::TARIFF_VALUE;
        $this->bidOffers->reward_percent = self::REWARD_PERCENT;
    }

    /**
     * @param float $tariffValue
     *
     * @return self
     */
    public function setTariffValue(float $tariffValue): self
    {
        $this->bidOffers->tariff_value = $tariffValue;
        return $this;
    }

    /**
     * @param float $rewardPercent
     *
     * @return self
     */
    public function setRewardPercent(float $rewardPercent): self
    {
        $this->bidOffers->reward_percent = $rewardPercent;
        return $this;
    }

    /**
     * @param float|null $desiredTariffValue
     *
     * @return self
     */
    public function setDesiredTariffValue(?float $desiredTariffValue = null): self
    {
        $this->bidOffers->desired_tariff_value = $desiredTariffValue;
        return $this;
    }

    /**
     * @param float|null $desiredRewardPercent
     *
     * @return self
     */
    public function setDesiredRewardPercent(?float $desiredRewardPercent = null): self
    {
        $this->bidOffers->desired_reward_percent = $desiredRewardPercent;
        return $this;
    }

    /**
     * @return BidOffer
     */
    public function getOffer(): BidOffer
    {
        return $this->bidOffers;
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
     * Расчет комиссии по заявке
     *
     * @return void
     */
    private function calculateFinalCommission(): void
    {
        $days = 365 + ((int)date("L"));
        $percent = ($this->bidOffers->tariff_value / $days) * $this->days;
        $this->bidOffers->final_commission = round(($this->execSum * $percent) / 100, 2);
        if ($this->hasDesired()) {
            if (empty($this->bidOffers->desired_tariff_value)) {
                $this->bidOffers->desired_tariff_value = $this->bidOffers->tariff_value;
            }
            $percent = ($this->bidOffers->desired_tariff_value / $days) * $this->days;
            $this->bidOffers->desired_final_commission = round(($this->execSum * $percent) / 100, 2);
        } else {
            $this->bidOffers->desired_final_commission = null;
        }
    }

    /**
     * Расчет КВ агента в рублях
     *
     * @return void
     */
    private function calculateFinalReward(): void
    {
        $this->bidOffers->reward_value =
            round(($this->bidOffers->final_commission * $this->bidOffers->reward_percent) / 100, 2);
        if ($this->hasDesired()) {
            if (empty($this->bidOffers->desired_reward_percent)) {
                $this->bidOffers->desired_reward_percent = $this->bidOffers->reward_percent;
            }
            $this->bidOffers->desired_reward_value =
                round(($this->bidOffers->desired_final_commission * $this->bidOffers->desired_reward_percent) / 100, 2);
        } else {
            $this->bidOffers->desired_reward_value = null;
        }
    }

    /**
     * Расчет комиссии банка
     *
     * @return void
     */
    private function calculateBasicCommission(): void
    {
        $this->bidOffers->bank_commission = $this->bidOffers->final_commission - $this->bidOffers->reward_value;
        if ($this->hasDesired()) {
            $this->bidOffers->desired_bank_commission = $this->bidOffers->desired_final_commission - $this->bidOffers->desired_reward_value;
        } else {
            $this->bidOffers->desired_bank_commission = null;
        }
    }

    private function hasDesired(): bool
    {
        return !empty($this->bidOffers->desired_tariff_value)
            || !empty($this->bidOffers->desired_reward_percent);
    }
}
