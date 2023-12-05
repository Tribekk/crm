<?php

namespace App\Http\Resources\AgentAct;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Curator\CuratorResources;

/**
 * Class AgentPartialResource
 *
 * @mixin \App\Models\AgentUser
 *
 * @package App\Http\Resources\AgentAct
 */
class AgentPartialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'inn' => $this->entity->inn,
            'kpp' => $this->entity->kpp,
            'shortName' => $this->entity->short_name,
            'fullName' => $this->entity->full_name,
            'fio' => $this->fio,
            'position' => $this->position,
            'taxationSystem' => $this->taxation_system,
            'priorityStatus' => $this->priority_status,
        ];
    }
}
