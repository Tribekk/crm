<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Dto\Request\ReturnTask\ReturnTaskDto;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use Illuminate\Support\Facades\DB;

readonly class TaskStatusService
{
    public function __construct(
        private TaskRepository     $taskRepository,
        private StateManager       $stateManager,
        private TaskWorkLogService $taskWorkLogService,
    )
    {
    }

    /**
     * Готова к работе
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function ready(Task $task, string $userId): void
    {
        $previousStatus = $task->status;
        $this->stateManager->ready($task);
        if ($previousStatus === TaskStatus::RETURNED) {
            $this->taskRepository->setResponsible($task, collect($task->user_chain)->last());
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        PlannedDateManager::recalculate($task->responsible_id);
        NotificationManager::send($task);
    }

    /**
     * Старт
     *
     * @param Task        $task
     * @param string      $userId
     * @param string|null $message
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function start(Task $task, string $userId, ?string $message = null): void
    {
        $previousStatus = $task->status;
        $this->stateManager->start($task);
        $this->taskWorkLogService->startWorkingSession($task, $userId);
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        if ($previousStatus === TaskStatus::READY) {
            PlannedDateManager::recalculate($task->responsible_id);
        }
        NotificationManager::send($task);
    }

    /**
     * @throws UnacceptableStatusException
     */
    public function finish(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        $this->stateManager->finish($task);
        if (!$this->taskWorkLogService->finishActiveWorkingSession($task, $userId)) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        PlannedDateManager::recalculate($task->responsible_id);
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * @throws UnacceptableStatusException
     */
    public function pause(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        $this->stateManager->pause($task);
        if (!$this->taskWorkLogService->finishActiveWorkingSession($task, $userId)) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * Возврат.
     *
     * @throws UnacceptableStatusException
     */
    public function return(Task $task, ReturnTaskDto $dto): void
    {
        DB::beginTransaction();
        $previousStatus = $task->status;
        $this->stateManager->return($task);
        $this->taskRepository->setResponsible($task, $dto->targetUserId);
        if (
            $previousStatus === TaskStatus::EXECUTING
            && !$this->taskWorkLogService->finishActiveWorkingSession($task, $dto->causerUserId)
        ) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskReturned($task, $dto));
        PlannedDateManager::recalculate($task->responsible_id);
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * Не актуально
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function notRelevant(Task $task, string $userId): void
    {
        $this->stateManager->notRelevant($task);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        NotificationManager::send($task);
    }

    /**
     * На проверке
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function check(Task $task, string $userId): void
    {
        $this->stateManager->check($task);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        PlannedDateManager::recalculate($task->responsible_id);
        NotificationManager::send($task);
    }

    /**
     * Проверена
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     * @throws UnacceptableStatusException
     */
    public function verified(Task $task, string $userId): void
    {
        $this->stateManager->verified($task);
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        PlannedDateManager::recalculate($task->responsible_id);
        NotificationManager::send($task);
    }
}
