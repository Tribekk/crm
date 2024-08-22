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
    )
    {
    }

    public function createTask(CreateTaskDto $dto, ?Model $model = null): Task
    {
        # TODO: запись в историю

        return $this->taskRepository->create($dto, $model);
    }
}
