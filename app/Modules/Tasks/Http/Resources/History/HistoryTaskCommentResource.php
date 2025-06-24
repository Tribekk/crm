<?php

namespace App\Modules\Tasks\Http\Resources\History;

use App\Helper\FormatterHelper;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Tasks\Http\Resources\TaskComment\TaskCommentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class HistoryTaskCommentResource extends TaskCommentResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'event' => 'comment'
        ]);
    }
}
