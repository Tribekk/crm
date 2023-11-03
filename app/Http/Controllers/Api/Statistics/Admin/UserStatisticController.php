<?php

namespace App\Http\Controllers\Api\Statistics\Admin;

use App\Http\ApiResponse;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Repository\Statistics\BidStatisticRepository;

/**
 * Class UserStatisticController
 *
 * @package App\Http\Controllers
 */
class UserStatisticController extends Controller
{
    /**
     * StatisticController constructor.
     *
     * @param BidStatisticRepository $userStatisticRepository
     */
    public function __construct(
        private BidStatisticRepository $userStatisticRepository,
    )
    {
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function monthStatistic(): JsonResponse
    {
        $data = $this->userStatisticRepository->getStatusStatistic(
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth(),
            request()->userId
        );

        return ApiResponse::success($data);
    }

    /**
     * @param int $user
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function releasedMonth(string $user): JsonResponse
    {
        /** @var User $targetUser */
        $targetUser = auth()->user();
        $from = Carbon::now()->startOfMonth();
        $to = Carbon::now()->endOfMonth();
        $data = $this->userStatisticRepository->getBidsByPeriod($user, $from, $to, $targetUser);
        $data['month'] = Carbon::now()->monthName;

        return ApiResponse::success($data);
    }

    /**
     * @param int $user
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function calendarStatistic(string $user): JsonResponse
    {
        $data = $this->userStatisticRepository->calendarStatistic($user);

        return ApiResponse::success($data);
    }

    /**
     *
     * @param int $user
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStatisticsBidCount(string $user)
    {
        $data = $this->userStatisticRepository->getStatisticsBidCount($user);
        return ApiResponse::success($data);
    }

    /**
     * Получить статистику по созданным заявкам
     *
     * @param int $user
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBidCreated(string $user, Request $request): JsonResponse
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
        ];
        $items = $this->userStatisticRepository->getBidCreatedStatistic($dateFrom, $dateTo, $user);

        $response['count'] = collect($items)->pluck('count')->sum();
        $response['sum'] = collect($items)->pluck('sum')->sum();
        $response['items'] = $items;


        return ApiResponse::success($response);
    }

    /**
     * Получить статистику по выданным заявкам
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBidReleased(string $user, Request $request): JsonResponse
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
        $items = $this->userStatisticRepository->getBidReleasedStatistic($dateFrom, $dateTo, $user);
        $response['count'] = collect($items)->pluck('count')->sum();
        $response['sum'] = collect($items)->pluck('sum')->sum();
        $response['items'] = $items;


        return ApiResponse::success($response);
    }

    /**
     * @param int $user
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAverageRate(string $user, Request $request): JsonResponse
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
        $items = $this->userStatisticRepository->averageRates($dateFrom, $dateTo, $user);
        $response['basic'] = $items->basic;
        $response['excess'] = $items->excess;
        $response['downgrade'] = $items->downgrade;


        return ApiResponse::success($response);
    }

    /**
     * @param int $user
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPercentageReleased(string $user, Request $request): JsonResponse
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
            'items' => $this->userStatisticRepository->getPercentageReleased($dateFrom, $dateTo, $user),
        ];

        return ApiResponse::success($response);
    }

    /**
     * Получить статистику по заработку
     *
     * @param int $userId
     * @param \Illuminate\Http\Request $request
     * @param \App\Repository\Statistics\BidStatisticRepository $userStatisticRepository
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function income(string $user, Request $request, BidStatisticRepository $userStatisticRepository): JsonResponse
    {
        if (!empty($request->dateFrom) && !empty($request->dateTo)) {
            $dateFrom = Carbon::parse($request->dateFrom);
            $dateTo = Carbon::parse($request->dateTo);
        } else {
            $dateFrom = Carbon::now()->subMonth()->startOfMonth();
            $dateTo = Carbon::now()->subMonth()->endOfMonth();
        }

        return ApiResponse::success($userStatisticRepository->getIncome($dateFrom, $dateTo, $user));
    }

    /**
     * Получить статистику по выданным заявкам
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Repository\Statistics\BidStatisticRepository $userStatisticRepository
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function main(string $user, Request $request, BidStatisticRepository $userStatisticRepository): JsonResponse
    {
        if (!empty($request->dateFrom) && !empty($request->dateTo)) {
            $dateFrom = Carbon::parse($request->dateFrom);
            $dateTo = Carbon::parse($request->dateTo);
        } else {
            $dateFrom = Carbon::now()->subMonth()->startOfMonth();
            $dateTo = Carbon::now()->subMonth()->endOfMonth();
        }

        return ApiResponse::success([
            'income' => $userStatisticRepository->getIncome($dateFrom, $dateTo, $user),
            'favoriteBank' => $userStatisticRepository->getFavoriteBank($dateFrom, $dateTo, $user),
            'favoriteProduct' => $userStatisticRepository->getFavoriteProduct($dateFrom, $dateTo, $user),
        ]);
    }

    /**
     * @param BidStatisticRepository $userStatisticRepository
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function funnelCreatedCountBids(string $user, BidStatisticRepository $userStatisticRepository, Request $request): JsonResponse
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
            'conversion' => $userStatisticRepository->funnelCreatedCountBids($dateFrom, $dateTo, $user),
        ];

        return ApiResponse::success($response);
    }

    /**
     * @param BidStatisticRepository $userStatisticRepository
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function funnelCreatedSumBids(string $user, BidStatisticRepository $userStatisticRepository, Request $request): JsonResponse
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
            'conversion' => $userStatisticRepository->funnelCreatedSumBids($dateFrom, $dateTo, $user),
        ];

        return ApiResponse::success($response);
    }

    /**
     * @param int $user
     * @param Request $request
     * @param BidStatisticRepository $userStatisticRepository
     * @return JsonResponse
     */
    public function getConversion(string $user, Request $request, BidStatisticRepository $userStatisticRepository): JsonResponse
    {
        if (!empty($request->dateFrom) && !empty($request->dateTo)) {
            $dateFrom = Carbon::parse($request->dateFrom);
            $dateTo = Carbon::parse($request->dateTo);
        } else {
            $dateFrom = Carbon::now()->subMonth()->startOfMonth();
            $dateTo = Carbon::now()->subMonth()->endOfMonth();
        }

        return ApiResponse::success($userStatisticRepository->getConversion($dateFrom, $dateTo, $user));
    }
}
