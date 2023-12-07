<?php

namespace App\Http\Controllers\Api\Bids;

use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Service\Bid\BidExtendedService;
use Illuminate\Http\JsonResponse;

/**
 * Class BidExtendedController
 *
 * @package App\Http\Controllers
 */
final class BidExtendedController
{
    /**
     * BidExtendedController constructor.
     *
     * @param BidExtendedService $bidExtendedService
     */
    public function __construct(
        private readonly BidExtendedService $bidExtendedService,
    )
    {
    }

    /**
     * Верификация пройдена
     *
     * @param Bid $bid
     * @return JsonResponse
     */
    public function verificationPassed(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->bidExtendedService->verificationPassed($bid));
    }
}
