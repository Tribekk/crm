<?php

namespace App\Repository\TaskTypes;

use App\Http\Dto\TaskTypes\CreateTaskTypeDto;
use App\Http\Dto\TaskTypes\UpdateTaskTypeDto;
use App\Models\TaskType;
use App\Repository\BaseAbstract;

class TaskTypesRepository extends BaseAbstract
{
    public function __construct(TaskType $model)
    {
        parent::__construct($model);
    }

    public function create(CreateTaskTypeDto $dto): TaskType
    {
        $taskType = new TaskType();

        $taskType->title = $dto->title;

        $taskType->save();

        return $taskType;
    }

    public function update(TaskType $taskType, UpdateTaskTypeDto $dto): TaskType
    {
        $taskType->title = $dto->title;
        $taskType->save();

        return $taskType;
    }
}
