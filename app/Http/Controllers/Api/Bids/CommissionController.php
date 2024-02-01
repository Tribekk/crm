<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\ApiResponse;
use App\Http\Requests\Commission\UpdateBankRequest;
use App\Http\Requests\Commission\UpdateRewardPercentRequest;
use App\Http\Requests\Commission\UpdateTariffValueRequest;
use App\Models\Bids\Bid;
use App\Service\Commission\CommissionCalculateService;
use Illuminate\Http\JsonResponse;

class CommissionController
{
    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function get(Bid $bid): JsonResponse
    {
        return ApiResponse::success($bid->commission);
    }

    /**
     * @param Bid               $bid
     * @param UpdateBankRequest $request
     *
     * @return JsonResponse
     */
    public function updateBank(Bid $bid, UpdateBankRequest $request): JsonResponse
    {
        $bid->commission->bank = $request->bank;
        $bid->commission->save();
        return ApiResponse::success($bid->commission);
    }

    /**
     * @param Bid                      $bid
     * @param UpdateTariffValueRequest $request
     *
     * @return JsonResponse
     */
    public function updateTariffValue(Bid $bid, UpdateTariffValueRequest $request): JsonResponse
    {
        $service = new CommissionCalculateService($bid->exec_sum, $bid->bg_days, $bid->commission);
        $bid->commission = $service->setTariffValue($request->value)->calculate()->getCommission();
        $bid->commission->save();
        return ApiResponse::success($bid->commission);
    }

    /**
     * @param Bid                        $bid
     * @param UpdateRewardPercentRequest $request
     *
     * @return JsonResponse
     */
    public function updateRewardPercent(Bid $bid, UpdateRewardPercentRequest $request): JsonResponse
    {
        $service = new CommissionCalculateService($bid->exec_sum, $bid->bg_days, $bid->commission);
        $bid->commission = $service->setRewardPercent($request->value)->calculate()->getCommission();
        $bid->commission->save();
        return ApiResponse::success($bid->commission);
    }
}
