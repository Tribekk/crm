<?php

namespace App\Modules\Crm\Modules\Base\Http\Resources\History;

use App\Enums\CrmEventEnum;
use App\Helper\FormatterHelper;
use App\Modules\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskLogResource extends JsonResource
{
    public function __construct(
        private readonly HistoryRecordInterface $task,
    )
    {
        parent::__construct($this->task);
    }

    public function toArray(Request $request): array
    {
        return [
            'event' => CrmEventEnum::TASK_LOG_RECORD,
            'id' => $this->id,
            'task_id' => $this->task_id,
            'type' => $this->type,
            'content' => $this->content,
            'message' => FormatterHelper::prepareHtmlText($this->message),
            'createdAt' => $this->created_at,
            'user' => [
                'id' => $this->user->id,
                'fio' => $this->user->fio,
            ],
            'task' => $this->task,
            'task_title' => $this->task->message,
            'task_responsible_fio' => $this->task->responsibleUser
                ? $this->task->responsibleUser->fio
                : null,
            'task_estimate' => (new EstimateParser())->toString($this->task->estimate_in_minutes * 60),
        ];
    }
}
