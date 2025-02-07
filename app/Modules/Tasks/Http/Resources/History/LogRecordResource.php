<?php

namespace App\Modules\Tasks\Http\Resources\History;

use App\Helper\FormatterHelper;
use App\Modules\Tasks\Models\TaskLog;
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
            'type' => $this->taskLog->type,
            'content' => $this->taskLog->content,
            'message' => FormatterHelper::prepareHtmlText($this->taskLog->message),
            'createdAt' => $this->taskLog->created_at,
            'user' => [
                'id' => $this->taskLog->user->id,
                'fio' => $this->taskLog->user->fio,
            ]
        ];
    }
}
