<?php

namespace App\Modules\Crm\Modules\Base\Http\Resources\History;

use App\Enums\CrmEventEnum;
use App\Helper\FormatterHelper;
use App\Models\TaskType;
use App\Models\User;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskLogResource extends JsonResource
{
    public function __construct(
        private readonly TaskLog $record,
    )
    {
        parent::__construct($this->record);
    }

    public function toArray(Request $request): array
    {
        $response = [
            'event' => CrmEventEnum::TASK_LOG_RECORD,
            'id' => $this->record->id,
            'task_id' => $this->record->task_id,
            'task_type' => TaskType::find($this->record->content['new']['type_id'] ?? null)->title ?? null,
            'type' => $this->record->type,
            'content' => $this->record->content,
            'created_at' => $this->record->created_at,
            'user' => [
                'id' => $this->record->user->id,
                'fio' => $this->record->user->getShortFio(),
            ],
        ];
        if ($this->record->type === EventType::CREATED) {
            $response['task'] = $this->getCreatedTask();
        }
        if ($this->record->type === EventType::STATUS_CHANGE) {
            $before = TaskStatus::tryFrom($this->record->content['old']['status'] ?? null);
            $response['before'] = $before ? [
                'title' => $before->getTitle(),
                'color' => $before->getColor(),
            ] : null;
            $after = TaskStatus::tryFrom($this->record->content['new']['status'] ?? null);
            $response['after'] = $after ? [
                'title' => $after->getTitle(),
                'color' => $after->getColor(),
            ] : null;
        }
        if ($this->record->type === EventType::RESPONSIBLE_CHANGE) {
            $response['before'] = User::find($this->record->content['old']['responsible_id'] ?? null)?->getShortFio();
            $response['after'] = User::find($this->record->content['new']['responsible_id'] ?? null)?->getShortFio();
        }
        if ($this->record->type === EventType::ESTIMATE_CHANGE) {
            $response['before'] = $this->record->content['old']['estimate_in_minutes']
                ? (new EstimateParser())->toString(($this->record->content['old']['estimate_in_minutes'] ?? 0) * 60)
                : null;
            $response['after'] = $this->record->content['new']['estimate_in_minutes']
                ? (new EstimateParser())->toString(($this->record->content['new']['estimate_in_minutes'] ?? 0) * 60)
                : null;
        }
        if ($this->record->type === EventType::COMMENT_CREATED) {
            $response['comment'] = $this->record->content['new']['message'];
        }
        return $response;
    }

    /**
     * @return array
     */
    private function getCreatedTask(): array
    {
        /** @var User|null $user */
        $responsible = User::find($this->record->content['new']['responsible_id'] ?? null);
        $after = TaskStatus::tryFrom($this->record->content['new']['status'] ?? null);
        return [
            'message' => FormatterHelper::prepareHtmlText($this->record->message),
            'type' => TaskType::find($this->record->content['new']['type_id'] ?? null)->title ?? null,
            'responsible' => FormatterHelper::inflect($responsible?->getShortFio()),
            'planned_date' => $this->record->content['new']['planned_date'] ?? null,
            'status' => [
                'title' => $after->getTitle(),
                'color' => $after->getColor(),
            ],
        ];
    }
}
