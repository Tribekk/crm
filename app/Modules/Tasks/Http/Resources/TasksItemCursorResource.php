<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TasksItemCursorResource extends JsonResource
{
    public function __construct(
        private readonly Task $task,
    )
    {
        parent::__construct($task);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->task->id,
            'author' => $this->task->author->fio,
            'responsible' => $this->task->responsibleUser->fio,
            'estimate' => $this->task->estimate_in_minutes ? (new EstimateParser())->toString($this->task->estimate_in_minutes * 60) : null,
            'type' => $this->task->type->title,
            'message' => $this->task->message,
            'isUrgency' => $this->task->is_urgency,
            'dealTitle' => $this->task->deal->title ?? null,
            'companyTitle' => $this->task->deal->company->entity->short_name ?? $this->task->deal->company->entity->full_name ?? null,
        ];
    }
}
