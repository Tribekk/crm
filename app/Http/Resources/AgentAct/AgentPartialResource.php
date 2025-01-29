<?php

namespace App\Http\Resources\AgentAct;

use App\Http\Resources\Curator\CuratorResources;
use App\Models\AgentUser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentPartialResource
 *
 * @mixin AgentUser
 *
 * @package App\Http\Resources\AgentAct
 */
class AgentPartialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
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
        ];
    }
}
