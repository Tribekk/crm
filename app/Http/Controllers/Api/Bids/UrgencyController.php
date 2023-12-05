<?php

namespace App\Http\Controllers\Api\Bids;

use App\Enums\UrgencyLevelEnum;
use App\Http\ApiResponse;
use App\Http\Requests\Bid\UpdateUrgencyRequest;
use App\Models\Bids\Bid;
use Exception;
use Illuminate\Http\JsonResponse;

class UrgencyController
{
    /**
     * Указать срочность заявки
     *
     * @param Bid $bid
     * @param UpdateUrgencyRequest $request
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function update(Bid $bid, UpdateUrgencyRequest $request): JsonResponse
    {
        $bid->urgency = $request->urgencyLevel !== UrgencyLevelEnum::DEFAULT;
        $bid->urgency_level = $request->urgencyLevel;
        $bid->save();
        return ApiResponse::success();
    }
}
