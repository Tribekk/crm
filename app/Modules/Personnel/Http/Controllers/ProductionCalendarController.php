<?php

namespace App\Modules\Personnel\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Personnel\Enums\ProductionCalendarType;
use App\Modules\Personnel\Http\Repository\ProductionCalendarRepository;
use App\Modules\Personnel\Services\ProductionCalendarService;
use Illuminate\Http\JsonResponse;

class ProductionCalendarController extends Controller
{
    public function __construct(private readonly ProductionCalendarRepository $repository)
    {
    }

    /**
     * @param int $year
     *
     * @return JsonResponse
     */
    public function get(int $year): JsonResponse
    {
        return ApiResponse::success($this->repository->getByYear($year));
    }

    /**
     * @return JsonResponse
     */
    public function getByToday(): JsonResponse
    {
        $type = ProductionCalendarService::getDayType();
        return ApiResponse::success([
            'type' => $type,
            'start' => ProductionCalendarService::getStartOfWorkingDay(),
            'end' => $type === ProductionCalendarType::SHORT
                ? ProductionCalendarService::getEndOfShortWorkingDay()
                : ProductionCalendarService::getEndOfWorkingDay()
        ]);
    }
}
