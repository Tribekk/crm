<?php

namespace App\Modules\Crm\Modules\Boards\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmState;
use App\Modules\Crm\Modules\Boards\Http\Resources\BoardResource;
use App\Modules\Crm\Modules\Boards\Http\Resources\ShortBoardResource;
use App\Modules\Crm\Modules\Boards\Repository\BoardRepository;
use Illuminate\Http\JsonResponse;

class BoardController extends Controller
{
    public function show(CrmBoard $board): JsonResponse
    {
        return ApiResponse::success(new BoardResource($board));
    }

    public function list(BoardRepository $repository): JsonResponse
    {
        return ApiResponse::success(ShortBoardResource::collection($repository->getAll()));
    }

    public function listStates(): JsonResponse
    {
        return ApiResponse::success(CrmState::all());
    }

    public function listVerbose(BoardRepository $repository): JsonResponse
    {
        return ApiResponse::success(BoardResource::collection($repository->getAll()));
    }
}
