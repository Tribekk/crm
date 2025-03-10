<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

readonly class TaskStatusService
{
    public function __construct(
        private TaskRepository     $taskRepository,
        private StateManager       $stateManager,
        private TaskWorkLogService $taskWorkLogService,
        private TaskPauseLogService $taskPauseLogService,
        private TaskCheckLogService $taskCheckLogService,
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
     */
    public function ready(Task $task, string $userId): void
    {
        $previousStatus = $task->status;
        DB::beginTransaction();
        try {
            $this->stateManager->ready($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        if ($previousStatus === TaskStatus::RETURNED) {
            $this->taskRepository->setResponsible($task, collect($task->user_chain)->last());
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        PlannedDateManager::recalculate($task->responsible_id);
        DB::commit();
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
     */
    public function start(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        if ($task->status === TaskStatus::PAUSED) {
            if (!$this->taskPauseLogService->finish($task, $userId)) {
                DB::rollBack();
                return;
            }
        } elseif ($task->status === TaskStatus::READY) {
            PlannedDateManager::recalculate($task->responsible_id);
        }
        try {
            $this->stateManager->start($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        $this->taskWorkLogService->start($task, $userId);
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * Выполнить задачу.
     *
     * @param Task        $task
     * @param string      $userId
     * @param string|null $message
     *
     * @return void
     */
    public function finish(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        try {
            $this->stateManager->finish($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        if (!$this->taskWorkLogService->finish($task, $userId)) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        PlannedDateManager::recalculate($task->responsible_id);
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * Пауза.
     *
     * @param Task        $task
     * @param string      $userId
     * @param string|null $message
     *
     * @return void
     */
    public function pause(Task $task, string $userId, ?string $message = null): void
    {
        DB::beginTransaction();
        try {
            $this->stateManager->pause($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        if (
            !$this->taskWorkLogService->finish($task, $userId)
            || !$this->taskPauseLogService->start($task, $userId)
        ) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId, $message));
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * Возврат
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     */
    public function return(Task $task, string $userId): void
    {
        DB::beginTransaction();
        $previousStatus = $task->status;
        try {
            $this->stateManager->return($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        $this->taskRepository->setResponsible($task, $task->author_id);
        if (
            $previousStatus === TaskStatus::EXECUTING
            && !$this->taskWorkLogService->finish($task, $userId)
            && !$this->taskPauseLogService->finish($task, $userId)
        ) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId));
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
     */
    public function notRelevant(Task $task, string $userId): void
    {
        DB::beginTransaction();
        try {
            $this->stateManager->notRelevant($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * На проверке
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     */
    public function check(Task $task, string $userId): void
    {
        DB::beginTransaction();
        try {
            $this->stateManager->check($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        if (!$this->taskCheckLogService->start($task, $userId)) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        PlannedDateManager::recalculate($task->responsible_id);
        DB::commit();
        NotificationManager::send($task);
    }

    /**
     * Проверена
     *
     * @param Task   $task
     * @param string $userId
     *
     * @return void
     */
    public function verified(Task $task, string $userId): void
    {
        DB::beginTransaction();
        try {
            $this->stateManager->verified($task);
        } catch (UnacceptableStatusException $e) {
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $e->getMessage());
            DB::rollBack();
            return;
        }
        if (!$this->taskCheckLogService->finish($task, $userId)) {
            DB::rollBack();
            return;
        }
        $task->stackEvent(new TaskStatusChanged($task, $userId));
        PlannedDateManager::recalculate($task->responsible_id);
        DB::commit();
        NotificationManager::send($task);
    }
}
