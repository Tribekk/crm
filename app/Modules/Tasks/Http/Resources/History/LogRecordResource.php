<?php

namespace App\Modules\Tasks\Http\Resources\History;

use App\Models\TaskLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LogRecordResource extends JsonResource
{
    public function __construct(
        private readonly TaskLog $taskLog,
    )
    {
        parent::__construct($this->taskLog);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->taskLog->id,
            'event' => 'log-record',
            'eventTitle' => __('task-events.status.' . strtolower($this->taskLog->status->value)),
            'message' => $this->taskLog->message,
            'createdAt' => $this->taskLog->created_at,
            'status' => $this->taskLog->status,
            'user' => [
                'id' => $this->taskLog->user->id,
                'fio' => $this->taskLog->user->fio,
            ]
        ];
    }
}
