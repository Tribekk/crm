<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\Resources\Bid\BidHistoryResource;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Models\Bids\BidLog;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class BidHistoryController extends Controller
{
    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getBidHistory(Bid $bid): JsonResponse
    {
        $history = BidLog::query()
            ->where('bid_id', $bid->id)
            ->orderBy('id')
            ->get();
        return ApiResponse::success(BidHistoryResource::collection($history));
    }
}
