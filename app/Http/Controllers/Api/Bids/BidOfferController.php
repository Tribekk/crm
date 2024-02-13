<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\ApiResponse;
use App\Http\Requests\BidOffer\StoreRequest;
use App\Http\Requests\BidOffer\UpdateBankRequest;
use App\Http\Requests\BidOffer\UpdateRewardPercentRequest;
use App\Http\Requests\BidOffer\UpdateTariffValueRequest;
use App\Models\Bids\Bid;
use App\Models\Bids\BidOffer;
use App\Service\BidOffer\BidOfferService;
use App\Service\BidOffer\CommissionCalculateService;
use Illuminate\Http\JsonResponse;

/**
 * Class BidOfferController
 *
 * @package App\Http\Controllers\Api\Bids
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidOfferController
{
    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function index(Bid $bid): JsonResponse
    {
        return ApiResponse::success($bid->offers);
    }

    /**
     * @param Bid          $bid
     * @param StoreRequest $request
     *
     * @return JsonResponse
     */
    public function store(Bid $bid, StoreRequest $request): JsonResponse
    {
        return ApiResponse::success(BidOfferService::store($bid, $request->bank ?? null));
    }

    /**
     * @param BidOffer          $offer
     *
     * @return JsonResponse
     */
    public function toggle(BidOffer $offer): JsonResponse
    {
        return ApiResponse::success(BidOfferService::toggle($offer));
    }

    /**
     * @param BidOffer          $offer
     * @param UpdateBankRequest $request
     *
     * @return JsonResponse
     */
    public function updateBank(BidOffer $offer, UpdateBankRequest $request): JsonResponse
    {
        $offer->bank = $request->bank;
        $offer->save();
        return ApiResponse::success($offer);
    }

    /**
     * @param BidOffer                 $offer
     * @param UpdateTariffValueRequest $request
     *
     * @return JsonResponse
     */
    public function updateTariffValue(BidOffer $offer, UpdateTariffValueRequest $request): JsonResponse
    {
        $service = new CommissionCalculateService($offer->bid->exec_sum, $offer->bid->bg_days, $offer);
        $offer = $service->setTariffValue($request->value)->calculate()->getOffer();
        $offer->save();
        return ApiResponse::success($offer);
    }

    /**
     * @param BidOffer                   $offer
     * @param UpdateRewardPercentRequest $request
     *
     * @return JsonResponse
     */
    public function updateRewardPercent(BidOffer $offer, UpdateRewardPercentRequest $request): JsonResponse
    {
        $service = new CommissionCalculateService($offer->bid->exec_sum, $offer->bid->bg_days, $offer);
        $offer = $service->setRewardPercent($request->value)->calculate()->getOffer();
        $offer->save();
        return ApiResponse::success($offer);
    }

    /**
     * @param BidOffer $offer
     *
     * @return JsonResponse
     */
    public function remove(BidOffer $offer): JsonResponse
    {
        $offer->delete();
        return ApiResponse::success();
    }
}
