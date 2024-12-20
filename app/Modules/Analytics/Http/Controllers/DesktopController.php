<?php

namespace App\Modules\Analytics\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Analytics\Http\Requests\DesktopRequest;
use App\Modules\Analytics\Repository\DesktopRepository;
use Illuminate\Http\JsonResponse;

class DesktopController extends Controller
{
    /**
     * Статистика: кол-во заявок по статусам
     *
     * @param DesktopRequest    $request
     * @param DesktopRepository $repository
     *
     * @return JsonResponse
     */
    public function getBoardsStatistics(DesktopRequest $request, DesktopRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->analytics($request->transform()));
    }

}
