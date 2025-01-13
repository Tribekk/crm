<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Analytics\Http\Requests\DesktopRequest;
use App\Modules\Analytics\Repository\Desktop\BoardsRepository;
use App\Modules\Analytics\Repository\Desktop\SingleBoardByStatePaidGroupByManagerRepository;
use App\Modules\Analytics\Repository\Desktop\SingleBoardGroupByManagerRepository;
use App\Modules\Analytics\Repository\Desktop\SingleBoardGroupBySourcesRepository;
use App\Modules\Analytics\Repository\Desktop\SingleBoardGroupByStatusesRepository;
use App\Modules\Analytics\Repository\Desktop\TaskAnalyticsRepository;
use App\Modules\Analytics\Repository\Desktop\TaskTypesRepository;
use Illuminate\Http\JsonResponse;

class DesktopController extends Controller
{
    /**
     * Статистика: кол-во заявок по статусам
     *
     * @param DesktopRequest   $request
     * @param BoardsRepository $repository
     *
     * @return JsonResponse
     */
    public function getBoardsStatistics(DesktopRequest $request, BoardsRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Статистика: кол-во заявок по статусам для воронки "Клиенты в активной работе"
     *
     * @param DesktopRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsStatusesStatistics(DesktopRequest $request): JsonResponse
    {
        $repository = new SingleBoardGroupByStatusesRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Статистика: кол-во заявок по статусам для воронки "Клиенты в активной работе"
     *
     * @param DesktopRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsSourcesStatistics(DesktopRequest $request): JsonResponse
    {
        $repository = new SingleBoardGroupBySourcesRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Статистика: кол-во созданных заявок по менеджеров для воронки "Клиенты в активной работе"
     *
     * @param DesktopRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsCreatedManagersStatistics(DesktopRequest $request): JsonResponse
    {
        $repository = new SingleBoardGroupByManagerRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Статистика: кол-во закрытых заявок по менеджеров для воронки "Клиенты в активной работе"
     *
     * @param DesktopRequest $request
     *
     * @return JsonResponse
     */
    public function getActiveClientsPaidManagersStatistics(DesktopRequest $request): JsonResponse
    {
        $repository = new SingleBoardByStatePaidGroupByManagerRepository('ACTIVE_CLIENTS');
        return ApiResponse::success($repository->analytics($request->transform()));
    }

    /**
     * Статистика: кол-во задач в работе у аналитиков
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
     * Статистика: кол-во задач в работе по типам
     *
     * @param TaskTypesRepository $repository
     *
     * @return JsonResponse
     */
    public function getExecutingTaskTypesStatistics(TaskTypesRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics());
    }
}
