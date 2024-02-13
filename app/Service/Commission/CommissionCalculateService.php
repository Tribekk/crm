<?php

declare(strict_types=1);

namespace App\Service\Commission;

use App\Enum\Commission\TariffTypeEnum;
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
        $this->bidOffers->reward_percent = $rewardPercent;
        $this->calculate();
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
    }

    /**
     * Расчет комиссии банка
     *
     * @return void
     */
    private function calculateBasicCommission(): void
    {
        $this->bidOffers->bank_commission = $this->bidOffers->final_commission - $this->bidOffers->reward_value;
    }
}
