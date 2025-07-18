<?php

namespace App\Modules\History\Http\Resources\TaskLog;

use App\Helper\FormatterHelper;
use App\Models\TaskType;
use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;

class TaskLogCreatedRecordResource extends TaskLogBaseRecordResource
{
    private const SPESIAL = ['Заведение заявок'];
    public function __construct(
        private readonly TaskLog $record,
    )
    {
        parent::__construct($this->record);
    }

    public function toArray(Request $request): array
    {
        $response = parent::toArray($request);

        /** @var User|null $user */
        $user = User::find($this->record->content['new']['responsible_id'] ?? null);
        $isSpecial = $user && in_array($user->fio, self::SPESIAL);

        $after = TaskStatus::tryFrom($this->record->content['new']['status'] ?? null);

        $response['task'] = [
            'message' => FormatterHelper::prepareHtmlText($this->record->task->message),
            'type' => TaskType::find($this->record->content['new']['type_id'] ?? null)->title ?? null,
            'responsible' => $isSpecial
                ? FormatterHelper::inflect($user?->getFio())
                : FormatterHelper::inflect($user?->getShortFio()),
            'is_special' => $isSpecial,
            'planned_date' => $this->record->content['new']['planned_date'] ?? null,
            'status' => [
                'title' => $after->getTitle(),
                'color' => $after->getColor(),
            ],
        ];
        return $response;
    }
}
