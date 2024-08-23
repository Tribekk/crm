<?php

namespace App\Service\Tasks;

use App\Events\Tasks\TaskCreated;
use App\Events\Tasks\TaskUpdated;
use App\Http\Dto\Tasks\Request\Create\CreateTaskDto;
use App\Models\Task;
use App\Repository\Tasks\TaskRepository;
use Illuminate\Database\Eloquent\Model;

class TasksService
{
    public function __construct(
        private readonly TaskRepository $taskRepository,
        private readonly StateManager   $stateManager,
    )
    {
    }

    public function createTask(CreateTaskDto $dto, ?Model $model = null): Task
    {
        $task = $this->taskRepository->create($dto, $model);
        event(new TaskCreated($task, $dto->authorId));
        return $task;
    }

    public function startTask(Task $task, string $userId): Task
    {
        $task->stackEvent(new TaskUpdated($task, $userId));
        return $this->stateManager->start($task);
    }

    public function pauseTask(Task $task, string $userId, string $message): Task
    {
        $task->stackEvent(new TaskUpdated($task, $userId, $message));
        return $this->stateManager->pause($task);
    }

    public function finishTask(Task $task, string $userId, string $message): Task
    {
        $task->stackEvent(new TaskUpdated($task, $userId, $message));
        return $this->stateManager->finish($task);
    }

    public function returnTask(Task $task, string $userId, string $message): Task
    {
        $task->stackEvent(new TaskUpdated($task, $userId, $message));
        return $this->stateManager->return($task);
    }
}
