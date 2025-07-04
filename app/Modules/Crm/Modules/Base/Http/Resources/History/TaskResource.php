<?php

namespace App\Modules\Crm\Modules\Base\Http\Resources\History;

use App\Enums\CrmEventEnum;
use App\Helper\FormatterHelper;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function __construct(
        private readonly Task $task,
    )
    {
        parent::__construct($this->task);
    }

    public function toArray(Request $request): array
    {
        return [
            'event' => CrmEventEnum::TASK,
            'id' => $this->task->id,
            'message' => FormatterHelper::prepareHtmlText($this->task->message),
            'createdAt' => $this->task->created_at,
            'responsibleUser' => [
                'id' => $this->task->responsibleUser->id,
                'fio' => $this->task->responsibleUser->getShortFio(),
            ],
            'type' => [
                'id' => $this->task->type->id,
                'title' => $this->task->type->title,
            ],
            'plannedDate' => $this->task->planned_date,
            'status' => $this->task->status,
            'timeSpentInMinutes' => $this->task->getTimeSpentInMinutes(),
            'timeSpentString' => (new EstimateParser())->toString($this->task->times->time_spent ?? 0),
            'countedTimeSpentInMinutes' => $this->task->getCountedTimeSpentInMinutes(),
            'countedTimeSpentString' => (new EstimateParser())->toString($this->task->times->counted ?? 0),
        ];
    }
}
