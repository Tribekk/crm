<?php

declare(strict_types=1);

namespace App\Service\BidOffer;

use App\Models\Bids\Bid;
use App\Models\Bids\BidOffer;
use Illuminate\Support\Facades\DB;

/**
 * Class BidOfferService
 *
 * @package App\Service\BidOffer
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidOfferService
{
    /**
     * Создать новое предложение
     *
     * @param Bid         $bid
     * @param string|null $bank
     *
     * @return BidOffer
     */
    public static function store(Bid $bid, ?string $bank = null): BidOffer
    {
        $offer = (new CommissionCalculateService($bid->exec_sum, $bid->bg_days))
            ->calculate()
            ->getOffer();
        $offer->bid()->associate($bid);
        $offer->save();

        if ($bank) {
            $offer->desired_bank_id = $bank;
            $offer->is_selected = true;
            $offer->save();
            self::selectionControl($bid->id, $offer->id);
        }

        return $offer;
    }

    /**
     * Переключить выбор предложения
     *
     * @param BidOffer $offer
     *
     * @return BidOffer
     */
    public static function toggle(BidOffer $offer): BidOffer
    {
        $offer->is_selected = !$offer->is_selected;
        $offer->save();

        if ($offer->is_selected) {
            self::selectionControl($offer->bid_id, $offer->id);
        }

        return $offer;
    }

    /**
     * @param BidOffer $offer
     * @param string   $bank
     *
     * @return BidOffer
     */
    public static function updateBank(BidOffer $offer, string $bank): BidOffer
    {
        $offer->bank_id = $bank;
        $offer->save();
        return $offer;
    }

    /**
     * @param BidOffer $offer
     * @param float    $value
     *
     * @return BidOffer
     */
    public static function updateTariffValue(BidOffer $offer, float $value): BidOffer
    {
        $offer = self::getCalculateService($offer)
            ->setTariffValue($value)
            ->calculate()
            ->getOffer();
        $offer->save();
        return $offer;
    }

    /**
     * @param BidOffer $offer
     * @param float    $value
     *
     * @return BidOffer
     */
    public static function updateRewardPercent(BidOffer $offer, float $value): BidOffer
    {
        $offer = self::getCalculateService($offer)
            ->setRewardPercent($value)
            ->calculate()
            ->getOffer();
        $offer->save();
        return $offer;
    }

    /**
     * @param BidOffer   $offer
     * @param float|null $value
     *
     * @return BidOffer
     */
    public static function updateDesiredTariffValue(BidOffer $offer, ?float $value = null): BidOffer
    {
        $offer = self::getCalculateService($offer)
            ->setDesiredTariffValue($value)
            ->calculate()
            ->getOffer();
        $offer->save();
        return $offer;
    }

    /**
     * @param BidOffer   $offer
     * @param float|null $value
     *
     * @return BidOffer
     */
    public static function updateDesiredRewardPercent(BidOffer $offer, ?float $value = null): BidOffer
    {
        $offer = self::getCalculateService($offer)
            ->setDesiredRewardPercent($value)
            ->calculate()
            ->getOffer();
        $offer->save();
        return $offer;
    }

    /**
     * Удалить запрос на желаемую комиссию, КВ, банк
     *
     * @param BidOffer $offer
     *
     * @return BidOffer|null
     */
    public static function removeDesired(BidOffer $offer): ?BidOffer
    {
        if (empty($offer->bank)) {
            self::remove($offer);
            return null;
        }
        $offer = self::getCalculateService($offer)
            ->setDesiredTariffValue()
            ->setDesiredRewardPercent()
            ->calculate()
            ->getOffer();
        $offer->save();
        return $offer;
    }

    /**
     * Утвердить запрос
     *
     * @param BidOffer $offer
     *
     * @return BidOffer|null
     */
    public static function approveDesired(BidOffer $offer): ?BidOffer
    {
        if ($offer->desired_bank_id) {
            $offer->bank_id = $offer->desired_bank_id;
            $offer->desired_bank_id = null;
        }
        $offer = self::getCalculateService($offer)
            ->setTariffValue($offer->desired_tariff_value ?? $offer->tariff_value)
            ->setRewardPercent($offer->desired_reward_percent ?? $offer->reward_percent)
            ->setDesiredTariffValue()
            ->setDesiredRewardPercent()
            ->calculate()
            ->getOffer();
        $offer->save();
        return $offer;
    }

    /**
     * @param BidOffer $offer
     *
     * @return void
     */
    public static function remove(BidOffer $offer): void
    {
        $offer->delete();
    }

    /**
     * @param string $bidId
     * @param string $selectedOfferId
     *
     * @return void
     */
    private static function selectionControl(string $bidId, string $selectedOfferId): void
    {
        DB::update('UPDATE bid_offers SET is_selected = false WHERE bid_id = ? AND id != ?', [
            $bidId,
            $selectedOfferId
        ]);
    }

    /**
     * @param BidOffer $offer
     *
     * @return CommissionCalculateService
     */
    private static function getCalculateService(BidOffer $offer): CommissionCalculateService
    {
        return new CommissionCalculateService($offer->bid->exec_sum, $offer->bid->bg_days, $offer);
    }
}
