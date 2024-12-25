<?php

namespace App\Modules\Tasks\Http\Controllers;

use App\Helpers\Yo;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Http\Requests\AddCommentRequest;
use App\Modules\Tasks\Http\Requests\ChangeEstimateRequest;
use App\Modules\Tasks\Http\Requests\ChangeResponsibleUserRequest;
use App\Modules\Tasks\Http\Requests\ChangeTaskTypeRequest;
use App\Modules\Tasks\Http\Requests\CreateTaskRequest;
use App\Modules\Tasks\Http\Requests\FinishTaskRequest;
use App\Modules\Tasks\Http\Requests\GetListAsAuthorRequest;
use App\Modules\Tasks\Http\Requests\GetListAsResponsibleRequest;
use App\Modules\Tasks\Http\Requests\GetTaskListRequest;
use App\Modules\Tasks\Http\Requests\PauseTaskRequest;
use App\Modules\Tasks\Http\Requests\ReturnTaskRequest;
use App\Modules\Tasks\Http\Requests\StartTaskRequest;
use App\Modules\Tasks\Http\Resources\AssignableUserResource;
use App\Modules\Tasks\Http\Resources\History\HistoryRecordResource;
use App\Modules\Tasks\Http\Resources\TaskListCollection;
use App\Modules\Tasks\Http\Resources\TaskRawResource;
use App\Modules\Tasks\Http\Resources\TaskTargetResource;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskListRepository;
use App\Modules\Tasks\Repository\TaskRawRepository;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\TasksService;
use App\Repository\User\UserRepository;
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

        return ApiResponse::success(new TaskRawResource($repository->find($task->id)));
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

        return ApiResponse::success(new TaskRawResource($repository->find($task->id)));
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
        $service->returnTask($request->getTask(), $request->transform());

        return ApiResponse::success();
    }

    public function changeResponsible(
        Task                         $task,
        TasksService                 $service,
        ChangeResponsibleUserRequest $request,
    ): JsonResponse
    {
        $service->changeResponsibleUser($task, $request->transform());

        return ApiResponse::success();
    }

    public function changeEstimate(
        Task                  $task,
        TasksService          $service,
        ChangeEstimateRequest $request,
    ): JsonResponse
    {
        $service->changeEstimate($task, $request->transform());

        return ApiResponse::success();
    }

    public function changeType(
        Task                  $task,
        TasksService          $service,
        ChangeTaskTypeRequest $request,
    ): JsonResponse
    {
        $service->changeTaskType($task, $request->transform());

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
