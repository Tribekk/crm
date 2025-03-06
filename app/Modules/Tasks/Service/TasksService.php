<?php

namespace App\Modules\Tasks\Service;

use App\Crm\Models\CrmComment;
use App\Crm\Models\CrmCommentFile;
use App\Crm\Modules\Deal\Service\Document\DealAccountingDocumentHelper;
use App\Models\User;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Dto\Request\Create\CreateTaskDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeEstimate\ChangeEstimateDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeHasError\ChangeHasErrorDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeIsUrgency\ChangeIsUrgencyDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType\ChangeTypeDto;
use App\Modules\Tasks\Dto\Request\ReturnTask\ReturnTaskDto;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskCommentAdded;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskEstimateChanged;
use App\Modules\Tasks\Events\TaskHasErrorChanged;
use App\Modules\Tasks\Events\TaskIsUrgencyChanged;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Events\TaskTypeChanged;
use App\Modules\Tasks\Http\Requests\AddCommentRequest;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Service\Broadcast\BroadcastCentrifugoService;
use App\Service\Comment\CommentFileService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

readonly class TasksService
{
    public function __construct(
        private TaskRepository             $taskRepository,
        private StateManager               $stateManager,
        private PlannedDateManager         $plannedDateManager,
        private BroadcastCentrifugoService $centrifugoService,
        private TaskWorkLogService         $taskWorkLogService,
    )
    {
    }

    public function createTask(CreateTaskDto $dto, ?Model $model = null): Task
    {
        $task = $this->taskRepository->create($dto, $model);
        event(new TaskCreated($task, $dto->authorId, $dto->message));
        $this->sendNotifications($task);
        $this->centrifugoService->sendPrivateToFront($task->responsible_id, ['action' => 'common/loadNonViewedTasks']);
        return $task;
    }

    public function startTask(Task $task, string $userId, ?string $message = null): void
    {
        $isReturnedTask = $task->status === TaskStatus::RETURNED;
        $isNewTask = $task->status === TaskStatus::NEW;

        $this->stateManager->start($task);

        $this->taskWorkLogService->startWorkingSession($task, $userId);
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));

        if ($isReturnedTask) {
            $this->plannedDateManager->startTaskAfterReturned($task);
        } elseif ($isNewTask) {
            $this->plannedDateManager->startTask($task);
        }
        $this->sendNotifications($task);
    }

    /**
     * @throws UnacceptableStatusException
     */
    public function pauseTask(Task $task, string $userId, ?string $message = null): void
    {
        if (
            $task->responsibleUser->hasAnyPermission(['task.useLimitPause'])
            && !ProductionCalendarService::isDayOf()
        ) {
            throw new UnacceptableStatusException("Нельзя поставить задачу на паузу в рабочее время");
        }
        $this->stateManager->pause($task);
        if ($this->taskWorkLogService->finishActiveWorkingSession($task, $userId)) {
            $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
            $this->sendNotifications($task);
        }
    }

    /**
     * @throws UnacceptableStatusException
     */
    public function finishTask(Task $task, string $userId, ?string $message = null): void
    {
        $this->stateManager->finish($task);
        if ($this->taskWorkLogService->finishActiveWorkingSession($task, $userId)) {
            $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
            $this->plannedDateManager->finishTask($task);
            $this->sendNotifications($task);
        }
    }

    /**
     * @throws UnacceptableStatusException
     */
    public function returnTask(Task $task, ReturnTaskDto $dto): void
    {
        if ($task->status !== TaskStatus::RETURNED) {
            $this->stateManager->return($task);
        }
        $this->taskRepository->setResponsible($task, $dto->targetUserId);
        if ($this->taskWorkLogService->finishActiveWorkingSession($task, $dto->causerUserId)) {
            event(new TaskReturned($task, $dto));
            $this->sendNotifications($task);
        }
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
        $this->sendNotifications($task);
    }

    public function changeResponsibleUser(Task $task, ChangeResponsibleDto $dto): void
    {
        $previousResponsibleId = $task->responsible_id;
        $task->stackEvent(new TaskResponsibleChanged($task, $dto));
        $this->taskRepository->changeResponsible($task, $dto);
        $this->plannedDateManager->changeResponsibleUser($task, $previousResponsibleId);
        $this->sendNotifications($task);
    }

    public function changeEstimate(Task $task, ChangeEstimateDto $dto): void
    {
        $task->stackEvent(new TaskEstimateChanged($task, $dto));
        $this->taskRepository->changeEstimate($task, $dto);
        $this->plannedDateManager->changeEstimate($task);
        $this->sendNotifications($task);
    }

    public function changeHasError(Task $task, ChangeHasErrorDto $dto): void
    {
        $task->stackEvent(new TaskHasErrorChanged($task, $dto));
        $this->taskRepository->changeHasError($task, $dto);
        $this->sendNotifications($task);
    }

    public function changeIsUrgency(Task $task, ChangeIsUrgencyDto $dto): void
    {
        $task->stackEvent(new TaskIsUrgencyChanged($task, $dto));
        $this->taskRepository->changeIsUrgency($task, $dto);
        $this->plannedDateManager->changeUrgency($task);
        $this->sendNotifications($task);
    }

    public function changeTaskType(Task $task, ChangeTypeDto $dto): void
    {
        $task->stackEvent(new TaskTypeChanged($task, $dto));

        $this->taskRepository->changeType($task, $dto);
        $this->sendNotifications($task);
    }

    public function markAsViewed(Task $task, User $user): void
    {
        $task->markViewedBy($user);

        if ($task->isDirty()) {
            $task->save();

            $this->centrifugoService->sendPrivateToFront($user->id, ['action' => 'common/loadNonViewedTasks']);
        }
        $this->sendNotifications($task);
    }

    public function markAsNonViewed(Task $task, User $user): void
    {
        $task->markNonViewedBy($user);

        if ($task->isDirty()) {
            $task->save();

            $this->centrifugoService->sendPrivateToFront($user->id, ['action' => 'common/loadNonViewedTasks']);
        }
        $this->sendNotifications($task);
    }

    private function sendNotifications(Task $task): void
    {
        foreach ($task->user_chain as $userId) {
            $this->centrifugoService->sendPrivateToFront($userId, ['action' => 'deal/loadDealHistory']);
        }
    }
}
