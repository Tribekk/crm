<?php

namespace App\Modules\History\Http\Resources;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmEvent;
use App\Modules\History\Contracts\HistoryRecordInterface;
use App\Modules\History\Http\Resources\CrmEvent\CrmEventRecordResource;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecordResource extends JsonResource
{
    public function __construct(
        private readonly HistoryRecordInterface $historyRecord,
    )
    {
        parent::__construct($this->historyRecord);
    }

    public function toArray(Request $request): array
    {
        if ($this->historyRecord instanceof CrmEvent) {
            return (new CrmEventRecordResource($this->historyRecord))->toArray($request);
        } else if ($this->historyRecord instanceof Task) {
            return (new TaskRecordResource($this->historyRecord))->toArray($request);
        } else if ($this->historyRecord instanceof TaskLog) {
            return (new TaskLogRecordResource($this->historyRecord))->toArray($request);
        } else if ($this->historyRecord instanceof CrmComment) {
            return (new DealCommentRecordResource($this->historyRecord))->toArray($request);
        }
        return [];
    }
}
