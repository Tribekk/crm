<?php

namespace App\Http\Controllers\Api\Directory;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Position\CreatePositionRequest;
use App\Http\Requests\Position\UpdatePositionRequest;
use App\Http\Resources\Position\PositionResource;
use App\Models\Position;
use App\Repository\Position\PositionRepository;
use App\Service\Position\PositionService;
use Illuminate\Http\JsonResponse;

class PositionController extends Controller
{
    public function index(PositionRepository $repository): JsonResponse
    {
        $list = $repository->all();
        return ApiResponse::success(PositionResource::collection($list));
    }

    public function create(CreatePositionRequest $request, PositionService $positionService): JsonResponse
    {
        $position = $positionService->create($request->toCreatePositionDto());
        return ApiResponse::success(new PositionResource($position));
    }

    public function update(Position $position, UpdatePositionRequest $request, PositionService $positionService): JsonResponse
    {
        $position = $positionService->update($position, $request->all());
        return ApiResponse::success(new PositionResource($position));
    }

    public function delete(Position $position, PositionService $positionService): JsonResponse
    {
        $positionService->delete($position);
        return ApiResponse::success();
    }
}
