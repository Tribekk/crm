<?php

declare(strict_types=1);

namespace App\Http\Resources\AgentAct;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentActResource
 *
 * @mixin \App\Models\AgentAct
 */
class AgentActResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'agent' => new AgentPartialResource($this->agent),
            'sig_flag' => $this->sig_flag,
            'path' => $this->path,
            'sig_path' => $this->sig_path,
            'count' => $this->count,
            'sum' => $this->sum,
            'commission' => $this->commission,
            'certificates' => $this->certificates,
            'date' => $this->date->format('n.Y'),
            'is_paid' => $this->is_paid,
            'paid_at' => $this->paid_at,
            'confirmed' => $this->confirmed,
            'hidden_for_agent' => $this->hidden_for_agent,
            'tags' => $this->tags,
            'agreement_target' => $this->agreement_target,
        ];
    
    }

}
