<?php

namespace App\Modules\History\Http\Resources\TaskLog;

use App\Models\User;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;

class TaskLogEstimateChangeRecordResource extends TaskLogBaseRecordResource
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

        $response['before'] = $this->record->content['old']['estimate_in_minutes']
            ? (new EstimateParser())->toString(($this->record->content['old']['estimate_in_minutes'] ?? 0) * 60)
            : null;
        $response['after'] = $this->record->content['new']['estimate_in_minutes']
            ? (new EstimateParser())->toString(($this->record->content['new']['estimate_in_minutes'] ?? 0) * 60)
            : null;

        return $response;
    }
}
