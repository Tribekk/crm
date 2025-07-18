<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Modules\Crm\Models\CrmDealSipuni;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class DealCallResource extends JsonResource
{
    public function __construct(private readonly CrmDealSipuni $call)
    {
        parent::__construct($call);
    }

    public function toArray(Request $request): array
    {
        return [
            'type' => $this->call->type,
            'status' => $this->call->status,
            'date' => $this->call->date,
            'scheme' => $this->call->scheme,
            'from' => $this->call->from,
            'fromUser' => $this->call->fromUser ? $this->call->fromUser->getShortFio() : null,
            'to' => $this->call->to,
            'toUser' => $this->call->toUser ? $this->call->toUser->getShortFio() : null,
            'to_answer' => $this->call->to_answer,
            'call_duration' => (new EstimateParser())->toString($this->call->call_duration),
            'conversation_duration' => (new EstimateParser())->toString($this->call->conversation_duration),
            'response_time' => (new EstimateParser())->toString($this->call->response_time),
            'label' => $this->call->label,
            'initiator' => $this->call->initiator,
            'url' => $this->call->path
                ? (config('app.url') . "/api/crm/v1/deal/{$this->call->crm_deal_id}/calls/audio/{$this->call->id}")
                : null,
            'is_new_client' => $this->call->is_new_client,
        ];
    }
}
