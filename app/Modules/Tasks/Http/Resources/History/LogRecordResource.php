<?php

namespace App\Modules\Tasks\Http\Resources\History;

use App\Enums\CrmEventEnum;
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
            'event' => CrmEventEnum::LOG_RECORD,
            'id' => $this->taskLog->id,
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
