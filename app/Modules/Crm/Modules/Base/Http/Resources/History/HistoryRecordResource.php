<?php

namespace App\Modules\Crm\Modules\Base\Http\Resources\History;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmEvent;
use App\Modules\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoryRecordResource extends JsonResource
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
            return (new EventResource($this->historyRecord))->toArray($request);
        } else if ($this->historyRecord instanceof Task) {
            return (new TaskResource($this->historyRecord))->toArray($request);
        } else if ($this->historyRecord instanceof TaskLog) {
            return (new TaskLogResource($this->historyRecord))->toArray($request);
        } else if ($this->historyRecord instanceof CrmComment) {
            return (new DealCommentResource($this->historyRecord))->toArray($request);
        }
        return [];
    }
}
