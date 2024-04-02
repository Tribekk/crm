<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\ApiResponse;
use App\Http\Requests\BidOffer\StoreRequest;
use App\Http\Requests\BidOffer\UpdateBankRequest;
use App\Http\Requests\BidOffer\UpdateRewardPercentRequest;
use App\Http\Requests\BidOffer\UpdateTariffValueRequest;
use App\Models\Bids\Bid;
use App\Models\Bids\BidOffer;
use App\Service\Bid\Documents\BidOfferDocumentService;
use App\Service\BidOffer\BidOfferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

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
     * Создать новое предложение
     *
     * @param Bid          $bid
     * @param StoreRequest $request
     *
     * @return JsonResponse
     */
    public function store(Bid $bid, StoreRequest $request): JsonResponse
    {
        $offer = BidOfferService::store($bid, $request->bank ?? null);
        (new BidOfferDocumentService($offer))->create();
        return ApiResponse::success($offer);
    }

    /**
     * Выбрать/отменить выбор предложение
     *
     * @param BidOffer          $offer
     *
     * @return JsonResponse
     */
    public function toggle(BidOffer $offer): JsonResponse
    {
        return ApiResponse::success(BidOfferService::toggle($offer));
    }

    /**
     * Изменить банк
     *
     * @param BidOffer          $offer
     * @param UpdateBankRequest $request
     *
     * @return JsonResponse
     */
    public function updateBank(BidOffer $offer, UpdateBankRequest $request): JsonResponse
    {
        $result = BidOfferService::updateBank($offer, $request->bank);
        (new BidOfferDocumentService($offer))->update();
        return ApiResponse::success($result);
    }

    /**
     * Изменить комиссию
     *
     * @param BidOffer                 $offer
     * @param UpdateTariffValueRequest $request
     *
     * @return JsonResponse
     */
    public function updateTariffValue(BidOffer $offer, UpdateTariffValueRequest $request): JsonResponse
    {
        return ApiResponse::success(BidOfferService::updateTariffValue($offer, $request->value));
    }

    /**
     * Изменить КВ
     *
     * @param BidOffer                   $offer
     * @param UpdateRewardPercentRequest $request
     *
     * @return JsonResponse
     */
    public function updateRewardPercent(BidOffer $offer, UpdateRewardPercentRequest $request): JsonResponse
    {
        return ApiResponse::success(BidOfferService::updateRewardPercent($offer, $request->value));
    }

    /**
     * Изменить желаемую комиссию
     *
     * @param BidOffer                 $offer
     * @param UpdateTariffValueRequest $request
     *
     * @return JsonResponse
     */
    public function updateDesiredTariffValue(BidOffer $offer, UpdateTariffValueRequest $request): JsonResponse
    {
        return ApiResponse::success(BidOfferService::updateDesiredTariffValue($offer, $request->value));
    }

    /**
     * Изменить желаемый КВ
     *
     * @param BidOffer                   $offer
     * @param UpdateRewardPercentRequest $request
     *
     * @return JsonResponse
     */
    public function updateDesiredRewardPercent(BidOffer $offer, UpdateRewardPercentRequest $request): JsonResponse
    {
        return ApiResponse::success(BidOfferService::updateDesiredRewardPercent($offer, $request->value));
    }

    /**
     * Удалить предложение
     *
     * @param BidOffer $offer
     *
     * @return JsonResponse
     */
    public function remove(BidOffer $offer): JsonResponse
    {
        (new BidOfferDocumentService($offer))->remove();
        BidOfferService::remove($offer);
        return ApiResponse::success();
    }

    /**
     * Удалить запрос
     *
     * @param BidOffer $offer
     *
     * @return JsonResponse
     */
    public function removeDesired(BidOffer $offer): JsonResponse
    {
        return ApiResponse::success(BidOfferService::removeDesired($offer));
    }

    /**
     * Утвердить запрос
     *
     * @param BidOffer $offer
     *
     * @return JsonResponse
     */
    public function approveDesired(BidOffer $offer): JsonResponse
    {
        return ApiResponse::success(BidOfferService::approveDesired($offer));
    }
}
