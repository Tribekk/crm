<?php

namespace App\Modules\Tasks\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Tasks\Http\Requests\AddCommentRequest;
use App\Modules\Tasks\Http\Requests\ChangeEstimateRequest;
use App\Modules\Tasks\Http\Requests\ChangeHasErrorRequest;
use App\Modules\Tasks\Http\Requests\ChangeIsUrgencyRequest;
use App\Modules\Tasks\Http\Requests\ChangeMessageRequest;
use App\Modules\Tasks\Http\Requests\ChangeResponsibleUserRequest;
use App\Modules\Tasks\Http\Requests\ChangeTaskTypeRequest;
use App\Modules\Tasks\Http\Requests\CreateTaskRequest;
use App\Modules\Tasks\Http\Requests\GetTaskListRequest;
use App\Modules\Tasks\Http\Resources\History\HistoryRecordResource;
use App\Modules\Tasks\Http\Resources\TaskListCollection;
use App\Modules\Tasks\Http\Resources\TaskResource;
use App\Modules\Tasks\Http\Resources\TasksListCursorResource;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskListRepository;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Modules\Tasks\Service\TasksService;
use App\Modules\Tasks\Service\TimeSpent\TaskTimeSpentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * @param GetTaskListRequest $request
     * @param TaskListRepository $repository
     *
     * @return JsonResponse
     */
    public function list(GetTaskListRequest $request, TaskListRepository $repository): JsonResponse
    {
        $list = $repository->allByCriteriaPaginator($request->transform());
        return ApiResponse::success(new TaskListCollection($list));
    }

    /**
     * @param TaskListRepository $repository
     *
     * @return JsonResponse
     */
    public function getCheckTaskCount(TaskListRepository $repository): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        return ApiResponse::success($repository->getCheckTaskCount($user));
    }

    /**
     * @param GetTaskListRequest $request
     * @param TasksService       $service
     *
     * @return JsonResponse
     */
    public function listGroupByStatuses(GetTaskListRequest $request, TasksService $service): JsonResponse
    {
        $result = $service->getTasksGroupByStatuses($request->transform(), $request->status);
        return ApiResponse::success(
            TasksListCursorResource::collection($result)
        );
    }

    /**
     * @param GetTaskListRequest $request
     * @param TasksService       $service
     *
     * @return JsonResponse
     */
    public function statsGroupByStatuses(GetTaskListRequest $request, TasksService $service): JsonResponse
    {
        return ApiResponse::success(
            $service->getStatsGroupByStatuses($request->transform())
        );
    }

    /**
     * @param CreateTaskRequest $request
     * @param TasksService      $service
     *
     * @return JsonResponse
     */
    public function create(CreateTaskRequest $request, TasksService $service): JsonResponse
    {
        $task = $service->createTask($request->transform());
        return ApiResponse::success(new TaskResource($task));
    }

    /**
     * @param Task           $task
     * @param TasksService   $service
     * @param TaskRepository $repository
     *
     * @return JsonResponse
     */
    public function show(Task $task, TasksService $service, TaskRepository $repository): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $service->markAsViewed($task, $user);
        return ApiResponse::success(new TaskResource($repository->get($task)));
    }

    /**
     * @param Task         $task
     * @param TasksService $service
     *
     * @return JsonResponse
     */
    public function delete(Task $task, TasksService $service): JsonResponse
    {
        $service->delete($task);
        return ApiResponse::success();
    }

    /**
     * @param TaskListRepository $repository
     *
     * @return JsonResponse
     */
    public function getNonViewedTasks(TaskListRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->nonViewedTaskIdsForUser(Auth::user()->id));
    }

    /**
     * @param Task           $task
     * @param TaskRepository $repository
     *
     * @return JsonResponse
     */
    public function getHistory(Task $task, TaskRepository $repository): JsonResponse
    {
        return ApiResponse::success(HistoryRecordResource::collection($repository->getHistory($task)));
    }

    /**
     * @param Task              $task
     * @param AddCommentRequest $request
     * @param TasksService      $service
     *
     * @return JsonResponse
     */
    public function addComment(Task $task, AddCommentRequest $request, TasksService $service): JsonResponse
    {
        $service->addComment($task, $request);

        return ApiResponse::success();
    }

    /**
     * @param Task                 $task
     * @param TasksService         $service
     * @param ChangeMessageRequest $request
     *
     * @return JsonResponse
     */
    public function changeMessage(
        Task                         $task,
        TasksService                 $service,
        ChangeMessageRequest         $request,
    ): JsonResponse
    {
        $service->changeMessage($task, $request->transform());
        return ApiResponse::success($task->message_updated_at);
    }

    /**
     * @param Task                         $task
     * @param TasksService                 $service
     * @param ChangeResponsibleUserRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function changeResponsible(
        Task                         $task,
        TasksService                 $service,
        ChangeResponsibleUserRequest $request,
    ): JsonResponse
    {
        $service->changeResponsibleUser($task, $request->transform());
        return ApiResponse::success();
    }

    /**
     * @param Task                  $task
     * @param TasksService          $service
     * @param ChangeEstimateRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function changeEstimate(
        Task                  $task,
        TasksService          $service,
        ChangeEstimateRequest $request,
    ): JsonResponse
    {
        $service->changeEstimate($task, $request->transform());

        return ApiResponse::success();
    }

    /**
     * @param Task                  $task
     * @param TasksService          $service
     * @param ChangeHasErrorRequest $request
     *
     * @return JsonResponse
     */
    public function changeHasError(
        Task                  $task,
        TasksService          $service,
        ChangeHasErrorRequest $request,
    ): JsonResponse
    {
        $service->changeHasError($task, $request->transform());
        return ApiResponse::success();
    }

    /**
     * @param Task                   $task
     * @param TasksService           $service
     * @param ChangeIsUrgencyRequest $request
     *
     * @return JsonResponse
     */
    public function changeIsUrgency(
        Task                   $task,
        TasksService           $service,
        ChangeIsUrgencyRequest $request,
    ): JsonResponse
    {
        $service->changeIsUrgency($task, $request->transform());
        return ApiResponse::success();
    }

    /**
     * @param Task                  $task
     * @param TasksService          $service
     * @param ChangeTaskTypeRequest $request
     *
     * @return JsonResponse
     */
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
     * @param Task           $task
     * @param TaskRepository $repository
     *
     * @return JsonResponse
     */
    public function recalculateTimes(
        Task           $task,
        TaskRepository $repository
    ): JsonResponse
    {
        (new TaskTimeSpentService($task))->calculate();
        return ApiResponse::success(new TaskResource($repository->get($task)));
    }
}
