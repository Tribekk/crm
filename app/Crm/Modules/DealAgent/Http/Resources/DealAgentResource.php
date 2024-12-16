<?php

namespace App\Crm\Modules\DealAgent\Http\Resources;

use App\Crm\Models\CrmDealAgent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealAgentResource extends JsonResource
{
    public function __construct(
        private readonly CrmDealAgent $dealAgent
    )
    {
        parent::__construct($dealAgent);
    }

    public function toArray(Request $request): array
    {
        return [
            'agent_id' => $this->dealAgent->agent_id,
            'commission' => $this->dealAgent->commission,
            'payment_status' => $this->dealAgent->payment_status,
        ];
    }
}
