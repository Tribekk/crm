<?php

namespace App\Http\Controllers\Api\Directory;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaskTypes\CreateTaskTypeRequest;
use App\Http\Requests\TaskTypes\UpdateTaskTypeRequest;
use App\Http\Resources\TaskTypes\TaskTypeResource;
use App\Models\TaskType;
use App\Repository\TaskTypes\TaskTypesRepository;
use App\Service\TaskTypes\TaskTypesService;
use Illuminate\Http\JsonResponse;

class TaskTypesController extends Controller
{
    public function __construct(
        private readonly TaskTypesService $taskTypesService,
    )
    {
    }

    public function index(TaskTypesRepository $repository): JsonResponse
    {
        return ApiResponse::success(TaskTypeResource::collection($repository->all()));
    }

    public function create(CreateTaskTypeRequest $request): JsonResponse
    {
        $taskType = $this->taskTypesService->create($request->toCreateTaskTypeDto());

        return ApiResponse::success(new TaskTypeResource($taskType));
    }

    public function update(TaskType $taskType, UpdateTaskTypeRequest $request): JsonResponse
    {
        $taskType = $this->taskTypesService->update($taskType, $request->toUpdateTaskTypeDto());

        return ApiResponse::success(new TaskTypeResource($taskType));
    }

    public function delete(TaskType $taskType): JsonResponse
    {
        $this->taskTypesService->delete($taskType);

        return ApiResponse::success();
    }

}
