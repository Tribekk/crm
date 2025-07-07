<?php

namespace App\Modules\History\Http\Resources;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmEvent;
use App\Modules\History\Contracts\HistoryRecordInterface;
use App\Modules\History\Http\Resources\CrmEvent\CrmEventRecordResource;
use App\Modules\History\Http\Resources\TaskLog\TaskLogRecordResource;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecordResource extends JsonResource
{
    public function __construct(
        private readonly HistoryRecordInterface $record
    )
    {
        parent::__construct($this->record);
    }

    public function toArray(Request $request): array
    {
        if ($this->record instanceof CrmEvent) {
            return (new CrmEventRecordResource($this->record))->toArray($request);
        } else if ($this->record instanceof Task) {
            return (new TaskRecordResource($this->record))->toArray($request);
        } else if ($this->record instanceof TaskLog) {
            return (new TaskLogRecordResource($this->record))->toArray($request);
        } else if ($this->record instanceof CrmComment) {
            return (new DealCommentRecordResource($this->record))->toArray($request);
        }
        return [];
    }
}
