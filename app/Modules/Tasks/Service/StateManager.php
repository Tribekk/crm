<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use Illuminate\Support\Facades\Log;

readonly class StateManager
{
    public function __construct(private TaskRepository $repository)
    {
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function new(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::NEW;
        return $this->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function ready(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::READY;
        return $this->assertStatus($task, $status, TaskStatus::NEW, TaskStatus::RETURNED, TaskStatus::EXECUTING)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function start(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::EXECUTING;
        return $this->assertStatus($task, $status, TaskStatus::READY, TaskStatus::LUNCH, TaskStatus::PAUSED, TaskStatus::VERIFIED)
            ->checkSingleExecuting($task)
            ->checkLunchTask($task)
            ->checkCheckTask($task)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function pause(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::PAUSED;
        return $this->assertStatus($task, $status, TaskStatus::EXECUTING, TaskStatus::LUNCH, TaskStatus::VERIFIED)
            ->checkDayOff($task)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function lunch(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::LUNCH;
        return $this->assertStatus($task, $status, TaskStatus::EXECUTING)
            ->checkSingleLunch($task)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function finish(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::FINISHED;
        return $this->assertStatus($task, $status, TaskStatus::EXECUTING)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function return(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::RETURNED;
        return $this->assertStatus($task, $status, TaskStatus::EXECUTING, TaskStatus::PAUSED, TaskStatus::READY)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function notRelevant(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::NOT_RELEVANT;
        return $this->assertStatus($task, $status, TaskStatus::RETURNED)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function check(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::CHECK;
        return $this->assertStatus($task, $status, TaskStatus::EXECUTING)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function verified(Task $task, ?string $userId = null): Task
    {
        $status = TaskStatus::VERIFIED;
        return $this->assertStatus($task, $status, TaskStatus::CHECK)
            ->updateStatus($task, $status, $userId);
    }

    /**
     * @param Task        $task
     * @param TaskStatus  $status
     * @param string|null $userId
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    private function updateStatus(Task $task, TaskStatus $status, ?string $userId): Task
    {
        $this->log($task, $status, $userId);
        $task->status = $status;
        $task->save();
        return $task;
    }

    /**
     * @param Task        $task
     * @param TaskStatus  $status
     * @param string|null $userId
     *
     * @return void
     */
    private function log(Task $task, TaskStatus $status, ?string $userId): void
    {
        if ($status === TaskStatus::CHECK) {
            TaskStatusLogService::start($task, $userId, $status);
        } elseif ($task->status === TaskStatus::VERIFIED) {
            TaskStatusLogService::finish($task, $task->status);
            if ($status === TaskStatus::PAUSED) {
                TaskStatusLogService::finish($task, TaskStatus::EXECUTING);
                TaskStatusLogService::start($task, $userId, TaskStatus::PAUSED);
            }
        } else {
            if (!TaskStatusLogService::toggle($task, $userId, $status, $task->status)) {
                Log::channel('task-actions')
                    ->error('Не удалось найти время установки статуса "' . $task->status->getTitle() . '": ' . $task->id);
                // throw new UnacceptableStatusException('Не удалось найти время установки статуса "' . $task->status->getTitle() . '"');
            }
        }
    }

    /**
     * @param Task       $task
     * @param TaskStatus $status
     * @param            ...$allowedStatuses
     *
     * @return $this
     * @throws UnacceptableStatusException
     */
    private function assertStatus(Task $task, TaskStatus $status, ...$allowedStatuses): static
    {
        if (!$task->responsibleUser->hasAnyPermission('task.useTimer')) {
            return $this;
        }
        if (!$task->status->in(...$allowedStatuses)) {
            $message = sprintf(
                'Задача #%s. Попытка изменить статус на %s из %s', $task->id, $status->value, $task->status->value
            );
            Log::channel('task-actions')
                ->error('При смене статуса заявки произошла ошибка: ' . $message);
            throw new UnacceptableStatusException($message);
        }

        return $this;
    }

    /**
     * @param Task $task
     *
     * @return $this
     * @throws UnacceptableStatusException
     */
    private function checkSingleExecuting(Task $task): static
    {
        // Может брать в работу несколько задач одновременно
        if ($task->responsibleUser->hasPermissionTo('task.lotOfTasksAtWork')) {
            return $this;
        }
        if ($this->repository->getExecutingTaskByResponsible($task->responsible_id)) {
            throw new UnacceptableStatusException('Невозможно взять задачу в работу, т.к. в работе находится другая задача');
        }
        return $this;
    }

    /**
     * @param Task $task
     *
     * @return $this
     * @throws UnacceptableStatusException
     */
    private function checkLunchTask(Task $task): static
    {
        // Может брать в работу несколько задач одновременно
        if ($task->responsibleUser->hasPermissionTo('task.lotOfTasksAtWork')) {
            return $this;
        }
        $launchTask = $this->repository->getLunchTaskByResponsible($task->responsible_id);
        if ($launchTask && $launchTask->id !== $task->id) {
            throw new UnacceptableStatusException('Невозможно взять задачу в работу, т.к. необходимо завершить задачу в статусе "Обед"');
        }
        return $this;
    }

    /**
     * @param Task $task
     *
     * @return $this
     * @throws UnacceptableStatusException
     */
    private function checkCheckTask(Task $task): static
    {
        // Может брать в работу несколько задач одновременно
        if ($task->responsibleUser->hasPermissionTo('task.lotOfTasksAtWork')) {
            return $this;
        }
        $checkTask = $this->repository->getCheckTaskByResponsible($task->responsible_id);
        if ($checkTask && $checkTask->id !== $task->id) {
            throw new UnacceptableStatusException('Невозможно взять задачу в работу, т.к. другая задача находится на проверке');
        }
        $verifiedTask = $this->repository->getVerifiedTaskByResponsible($task->responsible_id);
        if ($verifiedTask && $verifiedTask->id !== $task->id) {
            throw new UnacceptableStatusException('Невозможно взять задачу в работу, т.к. в работу необходимо взять задачу в статусе "Проверена"');
        }
        return $this;
    }

    /**
     * @param Task $task
     *
     * @return $this
     * @throws UnacceptableStatusException
     */
    private function checkSingleLunch(Task $task): static
    {
        if ($task->responsibleUser->getLunchToday()) {
            throw new UnacceptableStatusException('Вы уже использовали обед сегодня');
        }
        return $this;
    }

    /**
     * @param Task $task
     *
     * @return $this
     * @throws UnacceptableStatusException
     */
    private function checkDayOff(Task $task): static
    {
        if ($task->responsibleUser->hasAnyPermission(['task.useLimitPause']) && !ProductionCalendarService::isDayOf()) {
            throw new UnacceptableStatusException('Нельзя поставить задачу на паузу в рабочее время');
        }
        return $this;
    }
}
