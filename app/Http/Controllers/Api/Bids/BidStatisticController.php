<?php

namespace App\Http\Controllers\Api\Bids;

use App\Repository\Bid\BidStatistic\BidStatusesStatisticRepository;
use Carbon\Carbon;
use App\Http\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Repository\Bid\BidStatistic\BidLastReleasedStatisticRepository;

/**
 * Class BidStatisticController
 *
 * @package App\Http\Controllers
 */
class BidStatisticController extends Controller
{
    /**
     * Получить список выданных заявок
     *
     * @param Request                            $request
     * @param BidLastReleasedStatisticRepository $statisticRepository
     *
     * @return JsonResponse
     */
    public function lastReleasedBids(Request $request, BidLastReleasedStatisticRepository $statisticRepository): JsonResponse
    {
        return ApiResponse::success(
            $statisticRepository->filter($request->filter ?? [])->getPaginate()
        );
    }

    /**
     * Получить количество заявок в разных статусах
     *
     * @param Request                        $request
     * @param BidStatusesStatisticRepository $statisticRepository
     *
     * @return JsonResponse
     */
    public function statusesCount(Request $request, BidStatusesStatisticRepository $statisticRepository): JsonResponse
    {
        return ApiResponse::success(
            $statisticRepository->filter($request->filter ?? [])->getAll()
        );
    }
}
