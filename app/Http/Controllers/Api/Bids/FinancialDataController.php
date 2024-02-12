<?php

namespace App\Http\Controllers\Api\Bids;

use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Service\FinancialData\BalanceService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Psr\SimpleCache\InvalidArgumentException;

/**
 * Class FinancialDataController
 *
 * @package App\Http\Controllers\Api\Bids
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class FinancialDataController extends Controller
{
    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     * @throws InvalidArgumentException
     */
    public function reload(Bid $bid): JsonResponse
    {
        BalanceService::reloadBalance($bid);
        return ApiResponse::success();
    }
}
