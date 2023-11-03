<?php

namespace App\Http\Controllers\Api\Statistics;

use App\Http\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Repository\Statistics\BidStatisticRepository;

/**
 * Class AdminBidStatisticController
 *
 * @package App\Http\Controllers
 */
class AdminBidStatisticController extends Controller
{
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function dailyStatistic(BidStatisticRepository $statisticRepository): JsonResponse
    {
        $data = $statisticRepository->getStatusStatistic(
            Carbon::now()->startOfDay(),
            Carbon::now()->endOfDay()
        );

        return ApiResponse::success($data);
    }

    /**
     * Получить статистику по созданным заявкам
     *
     * @param \Illuminate\Http\Request                                        $request
     * @param \App\Repository\Statistics\Admin\BidReleasedStatisticRepository $statisticRepository
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function createdBids(Request $request, BidCreatedStatisticRepository $statisticRepository): JsonResponse
    {
        $groupType = $request->groupType ?? 'month';

        if (!empty($request->dateFrom) && !empty($request->dateTo)) {
            $dateFrom = Carbon::parse($request->dateFrom)->format('Y-m-d 00:00:01');
            $dateTo = Carbon::parse($request->dateTo)->format('Y-m-d 23:59:59');
        } else {
            $dateFrom = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d 00:00:01');
            $dateTo = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d 23:59:59');
        }

        $response = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ];
        $items = $statisticRepository->getBidStatistic($dateFrom, $dateTo, $request->bankSlug, $groupType, $request->curatorId, $request->all());

        $response['count'] = collect($items)->pluck('count')->sum();
        $response['sum'] = collect($items)->pluck('sum')->sum();
        $response['items'] = $items;


        return ApiResponse::success($response);
    }


    /**
     * @param \Illuminate\Http\Request                                        $request
     * @param \App\Repository\Statistics\Admin\BidReleasedStatisticRepository $statisticRepository
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function averageRates(Request $request, BidReleasedStatisticRepository $statisticRepository): JsonResponse
    {
        if (!empty($request->dateFrom) && !empty($request->dateTo)) {
            $dateFrom = Carbon::parse($request->dateFrom);
            $dateTo = Carbon::parse($request->dateTo);
        } else {
            $dateFrom = Carbon::now()->subMonth()->startOfMonth();
            $dateTo = Carbon::now()->subMonth()->endOfMonth();
        }

        $response = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ];
        $items = $statisticRepository->averageRates($dateFrom, $dateTo, $request->bankSlug, $request->curatorId);
        $response['basic'] = $items->basic;
        $response['excess'] = $items->excess;
        $response['downgrade'] = $items->downgrade;


        return ApiResponse::success($response);
    }

    /**
     * Получить статистику по созданным заявкам
     *
     * @param \Illuminate\Http\Request                                 $request
     * @param \App\Repository\Statistics\BidCreatedStatisticRepository $statisticRepository
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getConversion(Request $request, BidReleasedStatisticRepository $statisticRepository): JsonResponse
    {
        if (!empty($request->dateFrom) && !empty($request->dateTo)) {
            $dateFrom = Carbon::parse($request->dateFrom)->format('Y-m-d 00:00:01');
            $dateTo = Carbon::parse($request->dateTo)->format('Y-m-d 23:59:59');
        } else {
            $dateFrom = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d 00:00:01');
            $dateTo = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d 23:59:59');
        }

        $response = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'conversion' => $statisticRepository->conversion($dateFrom, $dateTo, $request->bankSlug, $request->curatorId)
        ];

        return ApiResponse::success($response);
    }

    /**
     * Получить статистику по выданным заявкам
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function releasedBids(Request $request, BidReleasedStatisticRepository $statisticRepository): JsonResponse
    {
        $groupType = $request->groupType ?? 'month';

        if (!empty($request->dateFrom) && !empty($request->dateTo)) {
            $dateFrom = Carbon::parse($request->dateFrom);
            $dateTo = Carbon::parse($request->dateTo);
        } else {
            $dateFrom = Carbon::now()->subMonth()->startOfMonth();
            $dateTo = Carbon::now()->subMonth()->endOfMonth();
        }

        $response = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ];
        $items = $statisticRepository->getBidStatistic($dateFrom, $dateTo, $request->bankSlug, $groupType, $request->curatorId);
        $response['count'] = collect($items)->pluck('count')->sum();
        $response['sum'] = collect($items)->pluck('sum')->sum();
        $response['items'] = $items;


        return ApiResponse::success($response);
    }
}
