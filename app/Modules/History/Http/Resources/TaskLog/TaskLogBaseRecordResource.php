<?php

namespace App\Modules\History\Http\Resources\TaskLog;

use App\Enums\CrmEventEnum;
use App\Models\TaskType;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskLogBaseRecordResource extends JsonResource
{
    public function __construct(
        private readonly TaskLog $record,
    )
    {
        parent::__construct($this->record);
    }

    public function toArray(Request $request): array
    {
        /** @var Task $task */
        $task = Task::find($this->record->task_id);
        return [
            'event' => CrmEventEnum::TASK_LOG_RECORD,
            'id' => $this->record->id,
            'task_id' => $this->record->task_id,
            'task_type' => TaskType::find($this->record->content['new']['type_id'] ?? null)->title ?? null,
            'status' => $task->status,
            'type' => $this->record->type,
            'content' => $this->record->content,
            'createdAt' => $this->record->created_at,
            'user' => [
                'id' => $this->record->user->id,
                'fio' => $this->record->user->getShortFio(),
            ],
        ];
    }
}
