<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Models\Agent;
use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentCollectionResources
 *
 * @package App\Http\Resources\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentCollectionResources extends JsonResource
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
        return [
            'id' => $this->agent->id,
            'name' => $this->agent->name,
            'contact_phone' => $this->agent->contact_phone,
            'last_name' => $this->agent->last_name,
            'middle_name' => $this->agent->middle_name,
            'first_name' => $this->agent->first_name,
            'position' => $this->agent->position,
            'birth_date' => $this->agent->birth_date,
            'type' => $this->agent->type,
            'platform' => $this->agent->platform,
            'category' => $this->agent->category,
            'entities' => AgentCollectionEntityResources::collection($this->agent->entities)
        ];
    }

}
