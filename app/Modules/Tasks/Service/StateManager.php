<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;

class StateManager
{
    public function __construct(private readonly TaskRepository $repository)
    {
    }

    /**
     * @param Task $task
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function start(Task $task): Task
    {
        $status = TaskStatus::EXECUTING;

        return $this->assertStatus($task, $status, TaskStatus::NEW, TaskStatus::RETURNED, TaskStatus::PAUSED)
            ->checkSingleExecuting($task)
            ->updateStatus($task, $status);
    }

    private function updateStatus(Task $task, TaskStatus $status): Task
    {
        $task->status = $status;

        if ($status === TaskStatus::EXECUTING) {
            $task->start_date = now();
        } else if ($status === TaskStatus::FINISHED) {
            $task->finish_date = now();
        }

        $task->save();

        return $task;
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
        if ($this->repository->getExecutingTaskByResponsible($task->responsible_id)) {
            throw new UnacceptableStatusException('Невозможно взять задачу в работу, т.к. в работе находится другая задача');
        }
        return $this;
    }

    /**
     * @param Task $task
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function pause(Task $task): Task
    {
        $status = TaskStatus::PAUSED;

        return $this->assertStatus($task, $status, TaskStatus::NEW, TaskStatus::EXECUTING)
            ->updateStatus($task, $status);
    }

    /**
     * @param Task $task
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function finish(Task $task): Task
    {
        $status = TaskStatus::FINISHED;

        return $this->assertStatus($task, $status, TaskStatus::EXECUTING)
            ->updateStatus($task, $status);
    }

    /**
     * @param Task $task
     *
     * @return Task
     * @throws UnacceptableStatusException
     */
    public function return(Task $task): Task
    {
        $status = TaskStatus::RETURNED;

        return $this->assertStatus($task, $status, TaskStatus::EXECUTING, TaskStatus::PAUSED)
            ->updateStatus($task, $status);
    }
}
