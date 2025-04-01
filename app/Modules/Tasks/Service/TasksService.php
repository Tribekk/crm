<?php

namespace App\Modules\Tasks\Service;

use App\Models\User;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Tasks\Dto\Request\Create\CreateTaskDto;
use App\Modules\Tasks\Dto\Request\List\CriteriaDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeEstimate\ChangeEstimateDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeHasError\ChangeHasErrorDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeIsUrgency\ChangeIsUrgencyDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType\ChangeTypeDto;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskCommentAdded;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskEstimateChanged;
use App\Modules\Tasks\Events\TaskHasErrorChanged;
use App\Modules\Tasks\Events\TaskIsUrgencyChanged;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Events\TaskTypeChanged;
use App\Modules\Tasks\Http\Requests\AddCommentRequest;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskCheckLog;
use App\Modules\Tasks\Models\TaskLunchLog;
use App\Modules\Tasks\Models\TaskPauseLog;
use App\Modules\Tasks\Models\TaskTime;
use App\Modules\Tasks\Models\TaskWorkLog;
use App\Modules\Tasks\Repository\TaskListRepository;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Modules\Tasks\Service\TaskActionService\TaskCheckLogService;
use App\Modules\Tasks\Service\TaskActionService\TaskLunchLogService;
use App\Modules\Tasks\Service\TaskActionService\TaskPauseLogService;
use App\Modules\Tasks\Service\TaskActionService\TaskWorkLogService;
use App\Service\Broadcast\BroadcastCentrifugoService;
use App\Service\Comment\CommentFileService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

readonly class TasksService
{
    public function __construct(
        private TaskStatusService          $taskStatusService,
        private TaskRepository             $taskRepository,
        private TaskListRepository         $taskListRepository,
        private BroadcastCentrifugoService $centrifugoService
    )
    {
    }

    public function getTasksGroupByStatuses(CriteriaDto $criteria, string|null $status): Collection
    {
        $statuses = !empty($status)
            ? collect([TaskStatus::from($status)])
            : collect(TaskStatus::cases());
        return collect($statuses)->map(function (TaskStatus $status) use ($criteria) {
            $tasks = $this->taskListRepository->allByCriteriaCursor($status->value, $criteria);
            return [
                'status' => [
                    'id' => $status->value,
                    'title' => $status->getTitle(),
                    'color' => $status->getColor()
                ],
                'tasks' => $tasks,
            ];
        })->keyBy('status.id');
    }

    public function getStatsGroupByStatuses(CriteriaDto $criteria): Collection
    {
        return collect($this->taskListRepository->getStatByStatus($criteria))
            ->map(function ($item) {
                return [
                    'count' => $item->count,
                    'status' => $item->status->value
                ];
            })->keyBy('status');
    }

    public function createTask(CreateTaskDto $dto, ?Model $model = null): Task
    {
        $task = $this->taskRepository->create($dto, $model);
        event(new TaskCreated($task, $dto->authorId, $dto->message));
        NotificationManager::send($task);
        $this->centrifugoService->sendPrivateToFront($task->responsible_id, ['action' => 'common/loadNonViewedTasks']);
        return $task;
    }

    public function addComment(Task $task, AddCommentRequest $request): void
    {
        event(new TaskCommentAdded($task, $request->user_id));
        /** @var CrmComment $comment */
        $comment = $task->comments()->create([
            'message' => $request->message,
            'user_id' => $request->user_id
        ]);
        (new CommentFileService())->upload($comment, $request->prepareAttachments);
        NotificationManager::send($task);
    }

    /**
     * @throws UnacceptableStatusException
     */
    public function changeResponsibleUser(Task $task, ChangeResponsibleDto $dto): void
    {
        DB::beginTransaction();
        $previousResponsibleId = $task->responsible_id;
        $task->stackEvent(new TaskResponsibleChanged($task, $dto));
        TasksService::cleanTaskTimes($task);
        if ($task->status === TaskStatus::EXECUTING) {
            $this->taskStatusService->ready($task, $dto->userId);
        }
        $this->taskRepository->changeResponsible($task, $dto);
        if ($task->estimate_in_minutes) {
            if ($task->status === TaskStatus::NEW) {
                $this->taskStatusService->ready($task, $dto->userId);
            }
        }
        PlannedDateManager::recalculate($previousResponsibleId);
        DB::commit();
    }

    /**
     * @throws UnacceptableStatusException
     */
    public function changeEstimate(Task $task, ChangeEstimateDto $dto): void
    {
        $this->taskRepository->changeEstimate($task, $dto);
        if ($task->responsible_id) {
            if ($task->status === TaskStatus::NEW) {
                $this->taskStatusService->ready($task, $dto->userId);
            }
        } else {
            PlannedDateManager::recalculate($task->responsible_id);
        }
        $task->stackEvent(new TaskEstimateChanged($task, $dto));
        NotificationManager::send($task);
    }

    public function changeHasError(Task $task, ChangeHasErrorDto $dto): void
    {
        $task->stackEvent(new TaskHasErrorChanged($task, $dto));
        $this->taskRepository->changeHasError($task, $dto);
        NotificationManager::send($task);
    }

    public function changeIsUrgency(Task $task, ChangeIsUrgencyDto $dto): void
    {
        $task->stackEvent(new TaskIsUrgencyChanged($task, $dto));
        $this->taskRepository->changeIsUrgency($task, $dto);
        PlannedDateManager::recalculate($task->responsible_id);
        NotificationManager::send($task);
    }

    public function changeTaskType(Task $task, ChangeTypeDto $dto): void
    {
        $task->stackEvent(new TaskTypeChanged($task, $dto));

        $this->taskRepository->changeType($task, $dto);
        NotificationManager::send($task);
    }

    public function markAsViewed(Task $task, User $user): void
    {
        $task->markViewedBy($user);

        if ($task->isDirty()) {
            $task->save();

            $this->centrifugoService->sendPrivateToFront($user->id, ['action' => 'common/loadNonViewedTasks']);
        }
        NotificationManager::send($task);
    }

    public function markAsNonViewed(Task $task, User $user): void
    {
        $task->markNonViewedBy($user);

        if ($task->isDirty()) {
            $task->save();

            $this->centrifugoService->sendPrivateToFront($user->id, ['action' => 'common/loadNonViewedTasks']);
        }
        NotificationManager::send($task);
    }

    /**
     * @param Task $task
     *
     * @return void
     */
    public static function cleanTaskTimes(Task $task): void
    {
        TaskWorkLog::where('task_id', $task->id)->delete();
        TaskLunchLog::where('task_id', $task->id)->delete();
        TaskPauseLog::where('task_id', $task->id)->delete();
        TaskCheckLog::where('task_id', $task->id)->delete();
        TaskTime::where('task_id', $task->id)->delete();
        $task->start_date = null;
        $task->finish_date = null;
        $task->save();
    }
}
