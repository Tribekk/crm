<?php

namespace App\Modules\Tasks\Http\Resources\History;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoryRecordResource extends JsonResource
{
    public function __construct(
        private readonly Model $model,
    )
    {
        parent::__construct($this->model);
    }

    public function toArray(Request $request): array
    {
        if ($this->model instanceof CrmComment) {
            return (new HistoryTaskCommentResource($this->model))->toArray($request);
        }

        if ($this->model instanceof TaskLog) {
            return (new LogRecordResource($this->model))->toArray($request);
        }

        return [];
    }
}
