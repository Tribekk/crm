<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Modules\Crm\Models\CrmDealAgent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealAgentResource extends JsonResource
{
    public function __construct(
        private readonly CrmDealAgent $agent,
    )
    {
        parent::__construct($agent);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->agent->id,
            'agent_id' => $this->agent->agent_id,
            'commission' => $this->agent->commission,
            'payment_status' => $this->agent->payment_status,
        ];
    }
}
