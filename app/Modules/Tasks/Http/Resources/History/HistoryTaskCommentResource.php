<?php

namespace App\Modules\Tasks\Http\Resources\History;

use App\Enums\CrmEventEnum;
use App\Modules\Tasks\Http\Resources\TaskComment\TaskCommentResource;
use Illuminate\Http\Request;

class HistoryTaskCommentResource extends TaskCommentResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'event' => CrmEventEnum::TASK_COMMENT
        ]);
    }
}
