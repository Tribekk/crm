<?php

namespace App\Modules\History\Http\Resources\TaskLog;

use App\Models\User;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;

class TaskLogCommentRecordResource extends TaskLogBaseRecordResource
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
        $response['comment'] = $this->record->content['new']['message'];
        return $response;
    }
}
