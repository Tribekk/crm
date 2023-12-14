<?php

namespace App\Http\Controllers\Api\Bids;

use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Service\Bid\BidHistoryService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class BidHistoryController extends Controller
{
    public function __construct(
        private BidHistoryService $service
    )
    { }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getBidHistory(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->service->getBidHistory($bid));
    }
}
