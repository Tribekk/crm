<?php

namespace App\Crm\Modules\Boards\Http\Controllers;

use App\Crm\Models\CrmBoard;
use App\Crm\Modules\Boards\Http\Resources\BoardResource;
use App\Crm\Modules\Boards\Http\Resources\DealResource;
use App\Crm\Modules\Boards\Http\Resources\ShortBoardResource;
use App\Crm\Modules\Boards\Repository\BoardRepository;
use App\Crm\Modules\Deal\Repository\DealRepository;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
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

    public function listVerbose(BoardRepository $repository): JsonResponse
    {
        return ApiResponse::success(BoardResource::collection($repository->getAll()));
    }

    public function getDeals(CrmBoard $board, DealRepository $repository): JsonResponse
    {
        $list = DealResource::collection($repository->getAllWithRelationsByBoardId($board->id));

        return ApiResponse::success($list);
    }
}
