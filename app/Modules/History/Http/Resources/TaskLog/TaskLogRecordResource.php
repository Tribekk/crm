<?php

namespace App\Modules\History\Http\Resources\TaskLog;

use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskLogRecordResource extends JsonResource
{
    public function __construct(
        private readonly TaskLog $record,
    )
    {
        parent::__construct($this->record);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        $record = new TaskLogBaseRecordResource($this->record);
        if ($this->record->type === EventType::CREATED) {
            $record = new TaskLogCreatedRecordResource($this->record);
        }
        if ($this->record->type === EventType::STATUS_CHANGE) {
            $record = new TaskLogStatusChangeRecordResource($this->record);
        }
        if ($this->record->type === EventType::RESPONSIBLE_CHANGE) {
            $record = new TaskLogResponsibleChangeRecordResource($this->record);
        } elseif ($this->record->type === EventType::ESTIMATE_CHANGE) {
            $record = new TaskLogEstimateChangeRecordResource($this->record);
        } elseif ($this->record->type === EventType::COMMENT_CREATED) {
            $record = new TaskLogCommentRecordResource($this->record);
        }
        return $record->toArray($request);
    }
}
