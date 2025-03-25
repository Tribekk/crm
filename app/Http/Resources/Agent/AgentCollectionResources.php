<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Http\Resources\Manager\ManagerResources;
use App\Http\Resources\User\UserResources;
use App\Models\Agent;
use App\Models\Department;
use App\Models\User\AgentUser;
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
            'last_name' => $this->agent->last_name,
            'middle_name' => $this->agent->middle_name,
            'first_name' => $this->agent->first_name,
            'position' => $this->agent->position,
            'name' => $this->agent->entity->short_name ?? $this->agent->entity->full_name,
            'inn' => $this->agent->entity->inn,
        ];
    }

}
