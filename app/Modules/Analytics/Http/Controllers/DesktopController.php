<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Analytics\Http\Requests\DesktopRequest;
use App\Modules\Analytics\Repository\Desktop\SingleBoardGroupBySourcesRepository;
use App\Modules\Analytics\Repository\Desktop\SingleBoardGroupByStatusesRepository;
use App\Modules\Analytics\Repository\Desktop\AbstractSingleBoardRepository;
use App\Modules\Analytics\Repository\Desktop\BoardsRepository;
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

}
