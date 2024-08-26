<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Core\Http\Resources\ArrayBasedCollection;
use App\Core\Http\Resources\ArrayBasedResource;
use App\Enums\Tasks\TaskStatus;
use App\Helpers\Yo;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\AddCommentRequest;
use App\Http\Requests\Tasks\CreateTaskRequest;
use App\Http\Requests\Tasks\FinishTaskRequest;
use App\Http\Requests\Tasks\GetListAsAuthorRequest;
use App\Http\Requests\Tasks\GetListAsResponsibleRequest;
use App\Http\Requests\Tasks\GetTaskListRequest;
use App\Http\Requests\Tasks\PauseTaskRequest;
use App\Http\Requests\Tasks\ReturnTaskRequest;
use App\Http\Requests\Tasks\StartTaskRequest;
use App\Http\Resources\Tasks\AssignableUserResource;
use App\Http\Resources\Tasks\History\HistoryRecordResource;
use App\Http\Resources\Tasks\TaskListCollection;
use App\Http\Resources\Tasks\TaskTargetResource;
use App\Models\Task;
use App\Repository\Tasks\TaskListRepository;
use App\Repository\Tasks\TaskRawRepository;
use App\Repository\Tasks\TaskRepository;
use App\Repository\User\UserRepository;
use App\Service\Tasks\TasksService;
use Illuminate\Http\JsonResponse;

class TasksController extends Controller
{
    public function list(GetTaskListRequest $request, TaskListRepository $repository): JsonResponse
    {
        $list = $repository->allByCriteria($request->transform());

        return ApiResponse::success(new TaskListCollection($list));
    }

    public function listAsResponsible(GetListAsResponsibleRequest $request, TaskListRepository $repository): JsonResponse
    {
        $list = $repository->allByCriteria($request->transform());

        return ApiResponse::success(new TaskListCollection($list));
    }

    public function listAsAuthor(GetListAsAuthorRequest $request, TaskListRepository $repository): JsonResponse
    {
        $list = $repository->allByCriteria($request->transform());

        return ApiResponse::success(new TaskListCollection($list));
    }

    public function getAssignableUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(AssignableUserResource::collection($repository->getAllEmployeesWithDepartments()));
    }

    public function show(Task $task, TasksService $service, TaskRawRepository $repository): JsonResponse
    {
        $service->markAsViewed($task, Yo::user());

        return ApiResponse::success(new ArrayBasedResource($repository->find($task->id)));
    }

    public function getNonViewedTasks(TaskListRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->nonViewedTaskIdsForUser(Yo::user()->id));
    }

    public function getTarget(Task $task): JsonResponse
    {
        return ApiResponse::success(new TaskTargetResource($task->taskable));
    }

    public function getHistory(Task $task, TaskRepository $repository): JsonResponse
    {
        return ApiResponse::success(HistoryRecordResource::collection($repository->getHistory($task)));
    }

    public function addComment(Task $task, AddCommentRequest $request, TasksService $service): JsonResponse
    {
        $service->addComment($task, $request->toAddCommentDto());

        return ApiResponse::success();
    }

    public function create(CreateTaskRequest $request, TasksService $service, TaskRawRepository $repository): JsonResponse
    {
        $task = $service->createTask($request->transform());

        return ApiResponse::success(new ArrayBasedResource($repository->find($task->id)));
    }

    public function start(TasksService $service, StartTaskRequest $request): JsonResponse
    {
        $service->startTask($request->getTask(), $request->getUserId(), $request->message);

        return ApiResponse::success();
    }

    public function pause(TasksService $service, PauseTaskRequest $request): JsonResponse
    {
        $service->pauseTask($request->getTask(), $request->getUserId(), $request->message);

        return ApiResponse::success();
    }

    public function finish(TasksService $service, FinishTaskRequest $request): JsonResponse
    {
        $service->finishTask($request->getTask(), $request->getUserId(), $request->message);

        return ApiResponse::success();
    }

    public function return(TasksService $service, ReturnTaskRequest $request): JsonResponse
    {
        $service->returnTask($request->getTask(), $request->getUserId(), $request->message);

        return ApiResponse::success();
    }

    /**
     * @return JsonResponse
     */
    public function statuses(): JsonResponse
    {
        $list = collect(TaskStatus::cases());
        return ApiResponse::success($list->map(fn(TaskStatus $status) => [
            'id' => $status->value,
            'title' => $status->getTitle(),
        ]));
    }
}
