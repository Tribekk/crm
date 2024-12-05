<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Analytics\Http\Requests\CreatedBidsRequest;
use App\Modules\Analytics\Repository\CreatedDealsRepository;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    /**
     * Аналитика: Созданные заявки
     *
     * @param CreatedBidsRequest     $request
     * @param CreatedDealsRepository $repository
     *
     * @return JsonResponse
     */
    public function getCreatedBids(CreatedBidsRequest $request, CreatedDealsRepository $repository): JsonResponse
    {
        return ApiResponse::success([
            'departments' => $repository->analyticsGroupByDepartments($request->transform()),
            'total' => $repository->analyticsTotal($request->transform()),
        ]);
    }

    /**
     * Аналитика: Выданные заявки
     *
     * @return JsonResponse
     */
    public function getIssuedBg(): JsonResponse
    {
        return ApiResponse::success([]);
    }

    /**
     * Аналитика: Рекламный трафик
     *
     * @return JsonResponse
     */
    public function getAdvertisingTraffic(): JsonResponse
    {
        return ApiResponse::success([]);
    }
}
