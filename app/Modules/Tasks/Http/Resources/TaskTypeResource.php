<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Models\TaskType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTypeResource extends JsonResource
{
    public function __construct(
        private readonly TaskType $type,
    )
    {
        parent::__construct($this->type);
    }

    public function toArray(Request $request): array
    {
        return [
            'title' => $this->type->title,
            'id' => $this->type->id
        ];
    }
}
