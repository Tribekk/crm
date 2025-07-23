<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Analytics\Http\Requests\AnalyticsRequest;
use App\Modules\Analytics\Http\Resources\PLAnalyticsResource;
use App\Modules\Analytics\Repository\Analytics\Deals\AgentsIncomeRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\ConsolidatedBanksRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\ConversionOfSourceRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\CreatedDealsRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\DepartmentIncomeRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\EntrySourceTypeDealsRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\InternshipEffectivenessRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\PaidDealAnalyticsRepository as PLRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\PaidDealsRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\RevenueAnalyticsRepository;
use App\Modules\Analytics\Repository\Analytics\Deals\SalaryRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\BoSummaryRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\CompaniesAnalyticsRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\ErrorReportRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\MonitoringClosedTaskRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\MonitoringTaskExecutionTimeRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\PlanFactRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\ProductionStandardHoursRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\TaskEfficiencyRepository;
use App\Modules\Analytics\Repository\Analytics\Tasks\TaskSummaryRepository;
use App\Modules\Analytics\Service\Report\AdvertisingTrafficAnalyticsReportService;
use App\Modules\Analytics\Service\Report\AgentsIncomeReportService;
use App\Modules\Analytics\Service\Report\BoSummaryReportService;
use App\Modules\Analytics\Service\Report\CompaniesAnalyticsReportService;
use App\Modules\Analytics\Service\Report\ConsolidatedBanksReportService;
use App\Modules\Analytics\Service\Report\ConversionOfSourceReportService;
use App\Modules\Analytics\Service\Report\CreatedBidsAnalyticsReportService;
use App\Modules\Analytics\Service\Report\DepartmentIncomeReportService;
use App\Modules\Analytics\Service\Report\ErrorReportService;
use App\Modules\Analytics\Service\Report\InternshipEffectivenessReportService;
use App\Modules\Analytics\Service\Report\IssuedBgAnalyticsReportService;
use App\Modules\Analytics\Service\Report\MonitoringClosedTaskReportService;
use App\Modules\Analytics\Service\Report\MonitoringTaskExecutionTimeReportService;
use App\Modules\Analytics\Service\Report\PLAnalyticsReportService;
use App\Modules\Analytics\Service\Report\PlanFactReportService;
use App\Modules\Analytics\Service\Report\ProductionStandardHoursReportService;
use App\Modules\Analytics\Service\Report\RevenueAnalyticsReportService;
use App\Modules\Analytics\Service\Report\SalaryReportService;
use App\Modules\Analytics\Service\Report\TaskEfficiencyReportService;
use App\Modules\Analytics\Service\Report\TaskSummaryReportService;
use App\Modules\Personnel\Services\DepartmentIncomeCalculateService;
use App\Modules\Personnel\Services\SalaryCalculateService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class AnalyticsController extends Controller
{
    /**
     * Отчет: Созданные заявки
     *
     * @param AnalyticsRequest       $request
     * @param CreatedDealsRepository $repository
     *
     * @return JsonResponse
     */
    public function getCreatedBids(AnalyticsRequest $request, CreatedDealsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->filter()));
    }

    /**
     * Excel: Созданные заявки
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
    ): void {
        $reportService->download(
            collect($repository->analytics($request->filter()))->toArray(),
            'Созданные заявки'
        );
    }

    /**
     * Отчет: Выданные заявки
     *
     * @param AnalyticsRequest    $request
     * @param PaidDealsRepository $repository
     *
     * @return JsonResponse
     */
    public function getIssuedBg(AnalyticsRequest $request, PaidDealsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->filter()));
    }

    /**
     * Excel: Выданные заявки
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
    ): void {
        $reportService->download(
            collect($repository->analytics($request->filter()))->toArray(),
            'Выданные гарантии'
        );
    }

    /**
     * Отчет: Рекламный трафик
     *
     * @param AnalyticsRequest               $request
     * @param EntrySourceTypeDealsRepository $repository
     *
     * @return JsonResponse
     */
    public function getAdvertisingTraffic(AnalyticsRequest $request, EntrySourceTypeDealsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->filter()));
    }

    /**
     * Excel: Рекламный трафик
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
    ): void {
        $reportService->download(
            collect($repository->analytics($request->filter()))->toArray(),
            'Рекламный трафик'
        );
    }

    /**
     * Отчет: Конверсия площадок
     *
     * @param AnalyticsRequest             $request
     * @param ConversionOfSourceRepository $repository
     *
     * @return JsonResponse
     */
    public function getConversionOfSource(AnalyticsRequest $request, ConversionOfSourceRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->filter()));
    }

    /**
     * Excel: Конверсия площадок
     *
     * @param AnalyticsRequest                $request
     * @param ConversionOfSourceRepository    $repository
     * @param ConversionOfSourceReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws InvalidArgumentException
     * @throws WriterNotOpenedException
     */
    public function getConversionOfSourceReport(
        AnalyticsRequest                $request,
        ConversionOfSourceRepository    $repository,
        ConversionOfSourceReportService $reportService
    ): void
    {
        $reportService->download(
            collect($repository->analytics($request->filter()))->toArray(),
            'Конверсия площадок'
        );
    }

    /**
     * Отчет: P&L
     *
     * @param AnalyticsRequest $request
     * @param PLRepository     $repository
     *
     * @return JsonResponse
     */
    public function getPL(AnalyticsRequest $request, PLRepository $repository): JsonResponse
    {
        $result = $repository->analytics($request->filter(), $request->sort());
        return ApiResponse::success([
            'total' => $result['total'],
            'items' => PLAnalyticsResource::collection($result['items'])
        ]);
    }

    /**
     * Excel: P&L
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
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'P&L'
        );
    }

    /**
     * Отчет: Еженедельный отчет по выручке
     *
     * @param AnalyticsRequest           $request
     * @param RevenueAnalyticsRepository $repository
     *
     * @return JsonResponse
     */
    public function getRevenue(AnalyticsRequest $request, RevenueAnalyticsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Еженедельный отчет по выручке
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
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Еженедельный отчет по выручке'
        );
    }

    /**
     * Отчет: Сводный отчет по банкам
     *
     * @param AnalyticsRequest            $request
     * @param ConsolidatedBanksRepository $repository
     *
     * @return JsonResponse
     */
    public function getConsolidatedBanks(AnalyticsRequest $request, ConsolidatedBanksRepository $repository): JsonResponse
    {
        $analytics = $repository->analytics($request->filter(), $request->sort());
        return ApiResponse::success([
            'rate' => $analytics['rate'],
            'commission' => $analytics['commission'],
            'items' => $analytics['items'],
        ]);
    }

    /**
     * Excel: Сводный отчет по банкам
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
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Сводный отчет по банкам'
        );
    }

    /**
     * Отчет: Доход агентов
     *
     * @param AnalyticsRequest       $request
     * @param AgentsIncomeRepository $repository
     *
     * @return JsonResponse
     */
    public function getAgentsIncome(AnalyticsRequest $request, AgentsIncomeRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Доход агентов
     *
     * @param AnalyticsRequest          $request
     * @param AgentsIncomeRepository    $repository
     * @param AgentsIncomeReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getAgentsIncomeReport(
        AnalyticsRequest          $request,
        AgentsIncomeRepository    $repository,
        AgentsIncomeReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Доход агентов'
        );
    }

    /**
     * Отчет: Год работы
     *
     * @param AnalyticsRequest                  $request
     * @param InternshipEffectivenessRepository $repository
     *
     * @return JsonResponse
     */
    public function getInternshipEffectiveness(AnalyticsRequest $request, InternshipEffectivenessRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Год работы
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
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Год работы'
        );
    }

    /**
     * Отчет "Зарплата МОП"
     *
     * @param AnalyticsRequest       $request
     * @param SalaryCalculateService $service
     * @param SalaryRepository       $repository
     *
     * @return JsonResponse
     */
    public function getSalary(
        AnalyticsRequest $request,
        SalaryCalculateService $service,
        SalaryRepository $repository
    ): JsonResponse {
        $filter = $request->filter();
        $service->calculateByPeriod(Carbon::parse($filter->getFrom()));
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel "Зарплата МОП"
     *
     * @param AnalyticsRequest                     $request
     * @param SalaryRepository                     $repository
     * @param SalaryReportService                  $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getSalaryReport(
        AnalyticsRequest                     $request,
        SalaryRepository    $repository,
        SalaryReportService $reportService
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Зарплата МОП'
        );
    }

    /**
     * Отчет "Доход по отделам: план/факт"
     *
     * @param AnalyticsRequest                 $request
     * @param DepartmentIncomeCalculateService $service
     * @param DepartmentIncomeRepository       $repository
     *
     * @return JsonResponse
     */
    public function getDepartmentIncome(
        AnalyticsRequest                 $request,
        DepartmentIncomeCalculateService $service,
        DepartmentIncomeRepository       $repository
    ): JsonResponse
    {
        $filter = $request->filter();
        $service->calculateByPeriod(Carbon::parse($filter->getFrom()));
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel "Доход по отделам: план/факт"
     *
     * @param AnalyticsRequest              $request
     * @param DepartmentIncomeRepository    $repository
     * @param DepartmentIncomeReportService $reportService
     *
     * @return void
     */
    public function getDepartmentIncomeReport(
        AnalyticsRequest              $request,
        DepartmentIncomeRepository    $repository,
        DepartmentIncomeReportService $reportService
    ): void
    {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Доход по отделам'
        );
    }

    /**
     * Отчет: Мониторинг времени выполнения задач
     *
     * @param AnalyticsRequest $request
     * @param MonitoringTaskExecutionTimeRepository $repository
     *
     * @return JsonResponse
     */
    public function getMonitoringTaskExecutionTime(
        AnalyticsRequest $request,
        MonitoringTaskExecutionTimeRepository $repository
    ): JsonResponse {
        return ApiResponse::success(
            $repository->setFilter($request->filter())
                ->setSort($request->sort())
                ->analytics()
        );
    }

    /**
     * Excel: Мониторинг времени выполнения задач
     *
     * @param AnalyticsRequest                         $request
     * @param MonitoringTaskExecutionTimeReportService $reportService
     * @param MonitoringTaskExecutionTimeRepository    $repository
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getMonitoringTaskExecutionTimeReport(
        AnalyticsRequest $request,
        MonitoringTaskExecutionTimeReportService $reportService,
        MonitoringTaskExecutionTimeRepository    $repository
    ): void {
        $reportService->download(
            $repository->setFilter($request->filter())
                ->setSort($request->sort())
                ->analytics(),
            'Мониторинг времени выполнения задач'
        );
    }

    /**
     * Отчет: Задачи, закрытые за 24ч
     *
     * @param AnalyticsRequest $request
     * @param MonitoringClosedTaskRepository $repository
     *
     * @return JsonResponse
     */
    public function getMonitoringClosedTask(
        AnalyticsRequest $request,
        MonitoringClosedTaskRepository $repository
    ): JsonResponse {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Задачи, закрытые за 24ч
     *
     * @param AnalyticsRequest $request
     * @param MonitoringClosedTaskRepository    $repository
     * @param MonitoringClosedTaskReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getMonitoringClosedTaskReport(
        AnalyticsRequest $request,
        MonitoringClosedTaskRepository    $repository,
        MonitoringClosedTaskReportService $reportService
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Задачи, закрытые за 24ч'
        );
    }

    /**
     * Отчет: План/факт
     *
     * @param AnalyticsRequest $request
     * @param PlanFactRepository      $repository
     *
     * @return JsonResponse
     */
    public function getPlanFact(
        AnalyticsRequest $request,
        PlanFactRepository      $repository
    ): JsonResponse {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: План/факт
     *
     * @param AnalyticsRequest $request
     * @param PlanFactRepository      $repository
     * @param PlanFactReportService   $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getPlanFactReport(
        AnalyticsRequest $request,
        PlanFactRepository      $repository,
        PlanFactReportService   $reportService
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'План, факт'
        );
    }

    /**
     * Отчет: Выработка нормы часов за месяц
     *
     * @param AnalyticsRequest $request
     * @param ProductionStandardHoursRepository $repository
     *
     * @return JsonResponse
     */
    public function getProductionStandardHours(
        AnalyticsRequest $request,
        ProductionStandardHoursRepository $repository
    ): JsonResponse {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Выработка нормы часов за месяц
     *
     * @param AnalyticsRequest $request
     * @param ProductionStandardHoursRepository    $repository
     * @param ProductionStandardHoursReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getProductionStandardHoursReport(
        AnalyticsRequest $request,
        ProductionStandardHoursRepository    $repository,
        ProductionStandardHoursReportService $reportService
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Выработка нормы часов за месяц'
        );
    }

    /**
     * Отчет: Отчёт по ошибкам
     *
     * @param AnalyticsRequest $request
     * @param ErrorReportRepository $repository
     *
     * @return JsonResponse
     */
    public function getErrorReport(
        AnalyticsRequest $request,
        ErrorReportRepository $repository
    ): JsonResponse {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Отчёт по ошибкам
     *
     * @param AnalyticsRequest $request
     * @param ErrorReportRepository    $repository
     * @param ErrorReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getErrorReportReport(
        AnalyticsRequest $request,
        ErrorReportRepository    $repository,
        ErrorReportService $reportService
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Отчет по ошибкам'
        );
    }

    /**
     * Отчет: Эффективность задач, поставленных ОП в ОА
     *
     * @param AnalyticsRequest $request
     * @param TaskEfficiencyRepository $repository
     *
     * @return JsonResponse
     */
    public function getTaskEfficiency(
        AnalyticsRequest $request,
        TaskEfficiencyRepository $repository
    ): JsonResponse {
        return ApiResponse::success(
            $repository->setFilter($request->filter())
                ->setSort($request->sort())
                ->analytics()
        );
    }

    /**
     * Excel: Эффективность задач, поставленных ОП в ОА
     *
     * @param AnalyticsRequest $request
     * @param TaskEfficiencyReportService $reportService
     * @param TaskEfficiencyRepository    $repository
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getTaskEfficiencyReport(
        AnalyticsRequest $request,
        TaskEfficiencyReportService $reportService,
        TaskEfficiencyRepository $repository
    ): void {
        $reportService->download(
            $repository->setFilter($request->filter())
                ->setSort($request->sort())
                ->analytics(),
            'Эффективность задач, поставленных ОП в ОА'
        );
    }

    /**
     * Отчет: Компании в аналитике
     *
     * @param AnalyticsRequest             $request
     * @param CompaniesAnalyticsRepository $repository
     *
     * @return JsonResponse
     */
    public function getCompaniesAnalytics(
        AnalyticsRequest $request,
        CompaniesAnalyticsRepository $repository
    ): JsonResponse {
        return ApiResponse::success(
            $repository->setFilter($request->filter())
                ->setSort($request->sort())
                ->analytics()
        );
    }

    /**
     * Excel: Компании в аналитике
     *
     * @param AnalyticsRequest                $request
     * @param CompaniesAnalyticsRepository    $repository
     * @param CompaniesAnalyticsReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getCompaniesAnalyticsReport(
        AnalyticsRequest $request,
        CompaniesAnalyticsRepository $repository,
        CompaniesAnalyticsReportService $reportService
    ): void {
        $reportService->download(
            $repository->setFilter($request->filter())
                ->setSort($request->sort())
                ->analytics(),
            'Компании в аналитике'
        );
    }

    /**
     * Отчет: сводка
     *
     * @param AnalyticsRequest      $request
     * @param TaskSummaryRepository $repository
     *
     * @return JsonResponse
     */
    public function getTaskSummary(
        AnalyticsRequest      $request,
        TaskSummaryRepository $repository
    ): JsonResponse {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Эффективность задач, поставленных ОП в ОА
     *
     * @param AnalyticsRequest         $request
     * @param TaskSummaryReportService $reportService
     * @param TaskSummaryRepository    $repository
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getTaskSummaryReport(
        AnalyticsRequest         $request,
        TaskSummaryReportService $reportService,
        TaskSummaryRepository    $repository
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Сводка'
        );
    }

    /**
     * Отчет: Сводка БО
     *
     * @param AnalyticsRequest    $request
     * @param BoSummaryRepository $repository
     *
     * @return JsonResponse
     */
    public function getBoSummary(
        AnalyticsRequest $request,
        BoSummaryRepository $repository
    ): JsonResponse {
        return ApiResponse::success($repository->analytics($request->filter(), $request->sort()));
    }

    /**
     * Excel: Сводка БО
     *
     * @param AnalyticsRequest       $request
     * @param BoSummaryRepository    $repository
     * @param BoSummaryReportService $reportService
     *
     * @return void
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function getBoSummaryReport(
        AnalyticsRequest $request,
        BoSummaryRepository $repository,
        BoSummaryReportService $reportService
    ): void {
        $reportService->download(
            $repository->analytics($request->filter(), $request->sort()),
            'Сводка БО'
        );
    }
}
