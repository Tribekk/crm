<?php

namespace App\Modules\Crm\Modules\Boards\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Enums\BoardType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Modules\Boards\Http\Requests\DealListRequest;
use App\Modules\Crm\Modules\Boards\Http\Resources\BoardResource;
use App\Modules\Crm\Modules\Boards\Http\Resources\DealByBoardResource;
use App\Modules\Crm\Modules\Boards\Http\Resources\ShortBoardResource;
use App\Modules\Crm\Modules\Boards\Http\Resources\StateResource;
use App\Modules\Crm\Modules\Boards\Repository\BoardRepository;
use App\Modules\Crm\Modules\Deal\Service\DealService;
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

    /**
     * @param CrmBoard        $board
     * @param DealListRequest $request
     * @param DealService     $service
     *
     * @return JsonResponse
     */
    public function getDeals(CrmBoard $board, DealListRequest $request, DealService $service): JsonResponse
    {
        $result = $service->getDealsGroupByStatuses($board, $request->filter, $request->state);
        return ApiResponse::success(
            DealByBoardResource::collection($result)
        );
    }

    public function getDealsStat(CrmBoard $board, DealListRequest $request, DealService $service): JsonResponse
    {
        return ApiResponse::success([
            'items' => $service->getDealsStatGroupByStatuses($board, $request->filter),
            'total' => $service->getDealsStat($board, $request->filter),
        ]);
    }
}
