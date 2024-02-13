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
        $offer = (new CommissionCalculateService($bid->exec_sum, $bid->bg_days))->calculate()->getOffer();
        $offer->bid()->associate($bid);
        $offer->save();

        if ($bank) {
            $offer->bank = $bank;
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
     * @param string $bidId
     * @param string $selectedOfferId
     *
     * @return void
     */
    private static function selectionControl(string $bidId, string $selectedOfferId): void
    {
        DB::update('UPDATE bid_offers SET is_selected = false
                  WHERE bid_id = ? AND id != ?',
            [
                $bidId,
                $selectedOfferId
            ]
        );
    }
}
