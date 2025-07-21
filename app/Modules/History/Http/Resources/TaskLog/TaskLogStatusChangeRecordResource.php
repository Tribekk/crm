<?php

namespace App\Modules\History\Http\Resources\TaskLog;

use App\Helper\FormatterHelper;
use App\Models\TaskType;
use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;

class TaskLogStatusChangeRecordResource extends TaskLogBaseRecordResource
{
    public function __construct(
        private readonly TaskLog $record,
    )
    {
        parent::__construct($this->record);
    }

    public function toArray(Request $request): array
    {
        $response = parent::toArray($request);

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

        return $response;
    }
}
