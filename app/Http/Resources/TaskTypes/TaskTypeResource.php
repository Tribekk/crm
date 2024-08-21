<?php

namespace App\Http\Resources\TaskTypes;

use App\Models\TaskType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTypeResource extends JsonResource
{
    public function __construct(
        private readonly TaskType $taskType,
    )
    {
        parent::__construct($this->taskType);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->taskType->id,
            'title' => $this->taskType->title,
        ];
    }
}
