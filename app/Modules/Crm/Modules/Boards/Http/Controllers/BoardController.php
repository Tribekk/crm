<?php

namespace App\Modules\Crm\Modules\Boards\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Enums\BoardType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Modules\Boards\Http\Requests\DealListRequest;
use App\Modules\Crm\Modules\Boards\Http\Resources\BoardResource;
use App\Modules\Crm\Modules\Boards\Http\Resources\DealResource;
use App\Modules\Crm\Modules\Boards\Http\Resources\ShortBoardResource;
use App\Modules\Crm\Modules\Boards\Http\Resources\StateResource;
use App\Modules\Crm\Modules\Boards\Repository\BoardRepository;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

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
        $states = new Collection();
        foreach (BoardType::plain() as $board) {
            $states = $states->merge(BoardType::from($board)->getStates());
        }
        return ApiResponse::success(StateResource::collection($states));
    }

    public function listVerbose(BoardRepository $repository): JsonResponse
    {
        return ApiResponse::success(BoardResource::collection($repository->getAll()));
    }

    public function getDeals(CrmBoard $board, DealListRequest $request, DealRepository $repository): JsonResponse
    {
        $list = DealResource::collection($repository->getAllWithRelationsByBoardId($board->id, $request->filter));

        return ApiResponse::success($list);
    }
}
