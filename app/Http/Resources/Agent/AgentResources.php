<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Http\Resources\User\UserShortResources;
use App\Models\Agent;
use App\Models\Entity\Entity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

/**
 * Class AgentCollectionResources
 *
 * @package App\Http\Resources\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentResources extends JsonResource
{
    public function __construct(
        private readonly Agent $agent
    )
    {
        parent::__construct($agent);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        /** @var User $user */
        $user = Auth::user();
        return [
            'id' => $this->agent->id,
            'name' => $this->agent->name,
            'contact_email' => $this->agent->contact_email,
            'contact_phone' => $this->agent->contact_phone,
            'contact_site' => $this->agent->contact_site,
            'last_name' => $this->agent->last_name,
            'middle_name' => $this->agent->middle_name,
            'first_name' => $this->agent->first_name,
            'position' => $this->agent->position,
            'birth_date' => $this->agent->birth_date,
            'type' => $this->agent->type,
            'platform' => $this->agent->platform,
            'category' => $this->agent->category,
            'entities' => AgentEntityResources::collection($this->agent->entities),
            'contacts' => AgentContactResources::collection(($this->agent->getAllowedContacts($user))),
            'managers' => UserShortResources::collection($this->agent->managers)
        ];
    }
}
