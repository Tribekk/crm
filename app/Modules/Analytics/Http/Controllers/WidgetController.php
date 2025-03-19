<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Analytics\Http\Requests\WidgetRequest;
use App\Modules\Analytics\Repository\Widgets\AnalystWorkloadRepository;
use App\Modules\Analytics\Repository\Widgets\BoardsRepository;
use App\Modules\Analytics\Repository\Widgets\CompletedTodayRepository;
use App\Modules\Analytics\Repository\Widgets\SingleBoardByStatePaidGroupByManagerRepository;
use App\Modules\Analytics\Repository\Widgets\SingleBoardGroupByManagerRepository;
use App\Modules\Analytics\Repository\Widgets\SingleBoardGroupBySourcesRepository;
use App\Modules\Analytics\Repository\Widgets\SingleBoardGroupByStatusesRepository;
use App\Modules\Analytics\Repository\Widgets\TaskAnalyticsRepository;
use App\Modules\Analytics\Repository\Widgets\TasksPlanFactRepository;
use App\Modules\Analytics\Repository\Widgets\TasksWithErrorsRepository;
use App\Modules\Analytics\Repository\Widgets\TaskTypesRepository;
use Illuminate\Http\JsonResponse;

class WidgetController extends Controller
{
    /**
     * Виджет: кол-во заявок по статусам
     *
     * @param WidgetRequest    $request
     * @param BoardsRepository $repository
     *
     * @return JsonResponse
     */
    public function getBoardsStatistics(WidgetRequest $request, BoardsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: кол-во заявок по статусам для воронки "Клиенты в активной работе"
     *
     * @param WidgetRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsStatusesStatistics(WidgetRequest $request): JsonResponse
    {
        $repository = new SingleBoardGroupByStatusesRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: кол-во заявок по статусам для воронки "Клиенты в активной работе"
     *
     * @param WidgetRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsSourcesStatistics(WidgetRequest $request): JsonResponse
    {
        $repository = new SingleBoardGroupBySourcesRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: кол-во созданных заявок по менеджеров для воронки "Клиенты в активной работе"
     *
     * @param WidgetRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsCreatedManagersStatistics(WidgetRequest $request): JsonResponse
    {
        $repository = new SingleBoardGroupByManagerRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: кол-во закрытых заявок по менеджеров для воронки "Клиенты в активной работе"
     *
     * @param WidgetRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsPaidManagersStatistics(WidgetRequest $request): JsonResponse
    {
        $repository = new SingleBoardByStatePaidGroupByManagerRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: кол-во задач в работе у аналитиков
     *
     * @param TaskAnalyticsRepository $repository
     *
     * @return JsonResponse
     */
    public function getExecutingTaskAnalyticsStatistics(TaskAnalyticsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics());
    }

    /**
     * Виджет: кол-во задач в работе по типам
     *
     * @param TaskTypesRepository $repository
     *
     * @return JsonResponse
     */
    public function getExecutingTaskTypesStatistics(TaskTypesRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics());
    }

    /**
     * Виджет: Нагрузка аналитиков
     *
     * @param WidgetRequest             $request
     * @param AnalystWorkloadRepository $repository
     *
     * @return JsonResponse
     */
    public function getAnalystWorkload(WidgetRequest $request, AnalystWorkloadRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: Выполнено за сегодняшний день
     *
     * @param WidgetRequest            $request
     * @param CompletedTodayRepository $repository
     *
     * @return JsonResponse
     */
    public function getCompletedToday(WidgetRequest $request, CompletedTodayRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: Задачи с ошибками
     *
     * @param WidgetRequest             $request
     * @param TasksWithErrorsRepository $repository
     *
     * @return JsonResponse
     */
    public function getTasksWithErrors(WidgetRequest $request, TasksWithErrorsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Виджет: Задачи план/факт
     *
     * @param WidgetRequest             $request
     * @param TasksPlanFactRepository $repository
     *
     * @return JsonResponse
     */
    public function getTasksPlanFact(WidgetRequest $request, TasksPlanFactRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }
}
