<?php

namespace App\Modules\History\Http\Resources\TaskLog;

use App\Helper\FormatterHelper;
use App\Models\TaskType;
use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;

class TaskLogResponsibleChangeRecordResource extends TaskLogBaseRecordResource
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

        $response['before'] = User::find($this->record->content['old']['responsible_id'] ?? null)?->getShortFio();
        $response['after'] = User::find($this->record->content['new']['responsible_id'] ?? null)?->getShortFio();

        return $response;
    }
}
