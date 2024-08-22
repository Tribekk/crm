<?php

namespace App\Service\Tasks;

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
        # TODO: запись в историю
        return $this->taskRepository->create($dto, $model);
    }

    public function startTask(Task $task): Task
    {
        # TODO: запись в историю
        return $this->stateManager->start($task);
    }

    public function pauseTask(Task $task, string $message): Task
    {
        # TODO: запись в историю
        return $this->stateManager->pause($task);
    }

    public function finishTask(Task $task, string $message): Task
    {
        # TODO: запись в историю
        return $this->stateManager->finish($task);
    }

    public function returnTask(Task $task, string $message): Task
    {
        # TODO: запись в историю
        return $this->stateManager->return($task);
    }
}
