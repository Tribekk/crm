<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Http\Resources\Agent\AgentContactResources;
use App\Http\Resources\User\UserShortResources;
use App\Models\User;
use App\Modules\Crm\Models\CrmDealAgent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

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
        /** @var User $user */
        $user = Auth::user();
        return [
            'id' => $this->agent->id,
            'agent_id' => $this->agent->agent_id,
            'entity_id' => $this->agent->entity_id,
            'commission' => $this->agent->commission,
            'payment_status' => $this->agent->payment_status,
            'contacts' => AgentContactResources::collection(($this->agent->agent->getAllowedContacts($user))),
            'name' => $this->agent->agent->name,
            'platform' => $this->agent->agent->platform ? $this->agent->agent->platform->getTitle() : null,
        ];
    }
}
