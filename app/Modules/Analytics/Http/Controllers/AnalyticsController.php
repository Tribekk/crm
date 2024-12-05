<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Analytics\Http\Requests\CreatedBidsRequest;
use App\Modules\Analytics\Repository\CreatedDealsRepository;
use App\Modules\Analytics\Service\Report\AnalyticsReportService;
use App\Modules\Analytics\Service\Report\CreatedBidsAnalyticsReportService;
use Illuminate\Http\JsonResponse;
use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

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
        return ApiResponse::success($repository->analyticsGroupByDepartments($request->transform()));
    }

    /**
     * Отчет: Созданные заявки
     *
     * @param CreatedBidsRequest                $request
     * @param CreatedDealsRepository            $repository
     * @param CreatedBidsAnalyticsReportService $reportService
     *
     * @throws IOException
     * @throws InvalidArgumentException
     * @throws WriterNotOpenedException
     */
    public function getCreatedBidsReport(
        CreatedBidsRequest $request,
        CreatedDealsRepository $repository,
        CreatedBidsAnalyticsReportService $reportService
    ): void
    {
        $reportService->download(
            collect($repository->analyticsGroupByDepartments($request->transform()))->toArray(),
            'Созданные заявки'
        );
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
