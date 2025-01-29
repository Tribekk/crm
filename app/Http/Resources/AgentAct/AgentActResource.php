<?php

declare(strict_types=1);

namespace App\Http\Resources\AgentAct;

use App\Models\Acts\Act;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentActResource
 *
 * @mixin Act
 */
class AgentActResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'agent' => new AgentPartialResource($this->agent),
            'sum' => $this->sum,
            'count' => $this->count,
            'commission' => $this->commission,
            'commission_tax' => $this->commission_tax,
            'date' => $this->date->translatedFormat('F Y'),
            'paid_at' => $this->paid_at,
            'is_paid' => !!$this->paid_at,
            'accepted' => $this->accepted,
            'is_accepted' => !!$this->accepted,
        ];

    }

}
