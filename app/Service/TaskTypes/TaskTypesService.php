<?php

namespace App\Service\TaskTypes;

use App\Http\Dto\TaskTypes\CreateTaskTypeDto;
use App\Http\Dto\TaskTypes\UpdateTaskTypeDto;
use App\Models\TaskType;
use App\Repository\TaskTypes\TaskTypesRepository;

class TaskTypesService
{
    public function __construct(
        private readonly TaskTypesRepository $taskTypesRepository,
    )
    {
    }

    public function create(CreateTaskTypeDto $dto): TaskType
    {
        return $this->taskTypesRepository->create($dto);
    }

    public function update(TaskType $taskType, UpdateTaskTypeDto $dto): TaskType
    {
        return $this->taskTypesRepository->update($taskType, $dto);
    }

    public function delete(TaskType $taskType): void
    {
        $this->taskTypesRepository->delete($taskType);
    }
}
