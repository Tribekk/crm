<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Analytics\Http\Requests\AnalyticsRequest;
use App\Modules\Analytics\Http\Requests\PeriodsAnalyticsRequest;
use App\Modules\Analytics\Http\Resources\ConsolidatedBanksAnalyticsResource;
use App\Modules\Analytics\Http\Resources\PLAnalyticsResource;
use App\Modules\Analytics\Repository\Analytics\Deals\ConsolidatedBanksRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\CreatedDealsRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\EntrySourceTypeDealsRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\InternshipEffectivenessRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\PaidDealAnalyticsRepository as PLRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\PaidDealsRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\RevenueAnalyticsRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\MonitoringClosedTaskRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\MonitoringTaskExecutionTimeRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\PlanFactRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\ProductionStandardHoursRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\TaskEfficiencyRepository;
use App\Modules\Analytics\Service\Report\AdvertisingTrafficAnalyticsReportService;
use App\Modules\Analytics\Service\Report\ConsolidatedBanksReportService;
use App\Modules\Analytics\Service\Report\CreatedBidsAnalyticsReportService;
use App\Modules\Analytics\Service\Report\InternshipEffectivenessReportService;
use App\Modules\Analytics\Service\Report\IssuedBgAnalyticsReportService;
use App\Modules\Analytics\Service\Report\MonitoringClosedTaskReportService;
use App\Modules\Analytics\Service\Report\MonitoringTaskExecutionTimeReportService;
use App\Modules\Analytics\Service\Report\PLAnalyticsReportService;
use App\Modules\Analytics\Service\Report\PlanFactReportService;
use App\Modules\Analytics\Service\Report\ProductionStandardHoursReportService;
use App\Modules\Analytics\Service\Report\RevenueAnalyticsReportService;
use App\Modules\Analytics\Service\Report\TaskEfficiencyReportService;
use Illuminate\Http\JsonResponse;
use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class AnalyticsController extends Controller
{
    /**
     * Аналитика: Созданные заявки
     *
     * @param AnalyticsRequest       $request
     * @param CreatedDealsRepository $repository
     *
     * @return JsonResponse
     */
    public function getCreatedBids(AnalyticsRequest $request, CreatedDealsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: Созданные заявки
     *
     * @param AnalyticsRequest                  $request
     * @param CreatedDealsRepository            $repository
     * @param CreatedBidsAnalyticsReportService $reportService
     *
     * @throws IOException
     * @throws InvalidArgumentException
     * @throws WriterNotOpenedException
     */
    public function getCreatedBidsReport(
        AnalyticsRequest                  $request,
        CreatedDealsRepository            $repository,
        CreatedBidsAnalyticsReportService $reportService
    ): void
    {
        $reportService->download(
            collect($repository->analytics($request->transform()))->toArray(),
            'Созданные заявки'
        );
    }

    /**
     * Аналитика: Выданные заявки
     *
     * @param AnalyticsRequest    $request
     * @param PaidDealsRepository $repository
     *
     * @return JsonResponse
     */
    public function getIssuedBg(AnalyticsRequest $request, PaidDealsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: Выданные заявки
     *
     * @param AnalyticsRequest               $request
     * @param PaidDealsRepository            $repository
     * @param IssuedBgAnalyticsReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws InvalidArgumentException
     * @throws WriterNotOpenedException
     */
    public function getIssuedBgReport(
        AnalyticsRequest               $request,
        PaidDealsRepository            $repository,
        IssuedBgAnalyticsReportService $reportService
    ): void
    {
        $reportService->download(
            collect($repository->analytics($request->transform()))->toArray(),
            'Выданные гарантии'
        );
    }

    /**
     * Аналитика: Рекламный трафик
     *
     * @param AnalyticsRequest               $request
     * @param EntrySourceTypeDealsRepository $repository
     *
     * @return JsonResponse
     */
    public function getAdvertisingTraffic(AnalyticsRequest $request, EntrySourceTypeDealsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: Рекламный трафик
     *
     * @param AnalyticsRequest                         $request
     * @param EntrySourceTypeDealsRepository           $repository
     * @param AdvertisingTrafficAnalyticsReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws InvalidArgumentException
     * @throws WriterNotOpenedException
     */
    public function getAdvertisingTrafficReport(
        AnalyticsRequest                         $request,
        EntrySourceTypeDealsRepository           $repository,
        AdvertisingTrafficAnalyticsReportService $reportService
    ): void
    {
        $reportService->download(
            collect($repository->analytics($request->transform()))->toArray(),
            'Рекламный трафик'
        );
    }

    /**
     * Аналитика: P&L
     *
     * @param AnalyticsRequest $request
     * @param PLRepository     $repository
     *
     * @return JsonResponse
     */
    public function getPL(AnalyticsRequest $request, PLRepository $repository): JsonResponse
    {
        $result = $repository->analytics($request->transform());
        return ApiResponse::success([
            'total' => $result['total'],
            'items' => PLAnalyticsResource::collection($result['items'])
        ]);
    }

    /**
     * Отчет: P&L
     *
     * @param AnalyticsRequest         $request
     * @param PLRepository             $repository
     * @param PLAnalyticsReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getPLReport(
        AnalyticsRequest         $request,
        PLRepository             $repository,
        PLAnalyticsReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->transform()),
            'P&L'
        );
    }

    /**
     * Аналитика: Еженедельный отчет по выручке
     *
     * @param AnalyticsRequest           $request
     * @param RevenueAnalyticsRepository $repository
     *
     * @return JsonResponse
     */
    public function getRevenue(AnalyticsRequest $request, RevenueAnalyticsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: Еженедельный отчет по выручке
     *
     * @param AnalyticsRequest              $request
     * @param RevenueAnalyticsRepository    $repository
     * @param RevenueAnalyticsReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getRevenueReportReport(
        AnalyticsRequest              $request,
        RevenueAnalyticsRepository    $repository,
        RevenueAnalyticsReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->transform()),
            'Еженедельный отчет по выручке'
        );
    }

    /**
     * Аналитика: Сводный отчет по банкам
     *
     * @param AnalyticsRequest            $request
     * @param ConsolidatedBanksRepository $repository
     *
     * @return JsonResponse
     */
    public function getConsolidatedBanks(AnalyticsRequest $request, ConsolidatedBanksRepository $repository): JsonResponse
    {
        $analytics = $repository->analytics($request->transform());
        return ApiResponse::success([
            'rate' => $analytics['rate'],
            'commission' => $analytics['commission'],
            'items' => ConsolidatedBanksAnalyticsResource::collection($analytics['items'])
        ]);
    }

    /**
     * Отчет: Сводный отчет по банкам
     *
     * @param AnalyticsRequest               $request
     * @param ConsolidatedBanksRepository    $repository
     * @param ConsolidatedBanksReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getConsolidatedBanksReport(
        AnalyticsRequest               $request,
        ConsolidatedBanksRepository    $repository,
        ConsolidatedBanksReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->transform()),
            'Сводный отчет по банкам'
        );
    }

    /**
     * Аналитика: Эффективность работников на этапе стажировки
     *
     * @param AnalyticsRequest                  $request
     * @param InternshipEffectivenessRepository $repository
     *
     * @return JsonResponse
     */
    public function getInternshipEffectiveness(AnalyticsRequest $request, InternshipEffectivenessRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: Эффективность работников на этапе стажировки
     *
     * @param AnalyticsRequest                     $request
     * @param InternshipEffectivenessRepository    $repository
     * @param InternshipEffectivenessReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getInternshipEffectivenessReport(
        AnalyticsRequest                     $request,
        InternshipEffectivenessRepository    $repository,
        InternshipEffectivenessReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->transform()),
            'Годовая эффективность менеджеров'
        );
    }

    /**
     * Аналитика: Мониторинг времени выполнения задач
     *
     * @param PeriodsAnalyticsRequest               $request
     * @param MonitoringTaskExecutionTimeRepository $repository
     *
     * @return JsonResponse
     */
    public function getMonitoringTaskExecutionTime(
        PeriodsAnalyticsRequest               $request,
        MonitoringTaskExecutionTimeRepository $repository
    ): JsonResponse
    {
        return ApiResponse::success($repository->setFilter($request->transform())->analytics());
    }

    /**
     * Отчет: Мониторинг времени выполнения задач
     *
     * @param PeriodsAnalyticsRequest                  $request
     * @param MonitoringTaskExecutionTimeReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getMonitoringTaskExecutionTimeReport(
        PeriodsAnalyticsRequest                  $request,
        MonitoringTaskExecutionTimeReportService $reportService,
        MonitoringTaskExecutionTimeRepository    $repository
    ): void
    {
        $reportService->download(
            $repository->setFilter($request->transform())->analytics(),
            'Мониторинг времени выполнения задач'
        );
    }

    /**
     * Аналитика: Контроль закрытых аналитиком задач
     *
     * @param PeriodsAnalyticsRequest        $request
     * @param MonitoringClosedTaskRepository $repository
     *
     * @return JsonResponse
     */
    public function getMonitoringClosedTask(
        PeriodsAnalyticsRequest        $request,
        MonitoringClosedTaskRepository $repository
    ): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: Контроль закрытых аналитиком задач
     *
     * @param PeriodsAnalyticsRequest           $request
     * @param MonitoringClosedTaskRepository    $repository
     * @param MonitoringClosedTaskReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getMonitoringClosedTaskReport(
        PeriodsAnalyticsRequest           $request,
        MonitoringClosedTaskRepository    $repository,
        MonitoringClosedTaskReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->transform()),
            'Контроль закрытых аналитиком задач'
        );
    }

    /**
     * Аналитика: План/факт
     *
     * @param PeriodsAnalyticsRequest $request
     * @param PlanFactRepository      $repository
     *
     * @return JsonResponse
     */
    public function getPlanFact(
        PeriodsAnalyticsRequest $request,
        PlanFactRepository      $repository
    ): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: План/факт
     *
     * @param PeriodsAnalyticsRequest $request
     * @param PlanFactRepository      $repository
     * @param PlanFactReportService   $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getPlanFactReport(
        PeriodsAnalyticsRequest $request,
        PlanFactRepository      $repository,
        PlanFactReportService   $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->transform()),
            'План, факт'
        );
    }

    /**
     * Аналитика: Выработка нормы часов за месяц
     *
     * @param PeriodsAnalyticsRequest           $request
     * @param ProductionStandardHoursRepository $repository
     *
     * @return JsonResponse
     */
    public function getProductionStandardHours(
        PeriodsAnalyticsRequest           $request,
        ProductionStandardHoursRepository $repository
    ): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Отчет: Выработка нормы часов за месяц
     *
     * @param PeriodsAnalyticsRequest              $request
     * @param ProductionStandardHoursRepository    $repository
     * @param ProductionStandardHoursReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getProductionStandardHoursReport(
        PeriodsAnalyticsRequest              $request,
        ProductionStandardHoursRepository    $repository,
        ProductionStandardHoursReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->transform()),
            'Выработка нормы часов за месяц'
        );
    }

    /**
     * Аналитика: Эффективность задач, поставленных ОП в ОА
     *
     * @param PeriodsAnalyticsRequest  $request
     * @param TaskEfficiencyRepository $repository
     *
     * @return JsonResponse
     */
    public function getTaskEfficiency(
        PeriodsAnalyticsRequest $request,
        TaskEfficiencyRepository $repository
    ): JsonResponse
    {
        return ApiResponse::success($repository->setFilter($request->transform())->analytics());
    }

    /**
     * Отчет: Эффективность задач, поставленных ОП в ОА
     *
     * @param PeriodsAnalyticsRequest     $request
     * @param TaskEfficiencyReportService $reportService
     * @param TaskEfficiencyRepository    $repository
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getTaskEfficiencyReport(
        PeriodsAnalyticsRequest     $request,
        TaskEfficiencyReportService $reportService,
        TaskEfficiencyRepository $repository
    ): void
    {
        $reportService->download(
            $repository->setFilter($request->transform())->analytics(),
            'Эффективность задач, поставленных ОП в ОА'
        );
    }
}
