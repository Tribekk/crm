<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\GetTaskListRequest;
use App\Http\Resources\Tasks\TaskListResource;
use App\Repository\Tasks\TaskListRepository;
use Illuminate\Http\JsonResponse;

class TasksController extends Controller
{
    public function list(GetTaskListRequest $request, TaskListRepository $repository): JsonResponse
    {
        $list = $repository->allByCriteria($request->transform());

        return ApiResponse::success(new TaskListResource($list));
    }
}
