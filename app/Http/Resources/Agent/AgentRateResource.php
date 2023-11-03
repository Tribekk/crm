<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use JetBrains\PhpStorm\ArrayShape;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Curator\CuratorResources;

/**
 * Class AgentRateResources
 *
 * Информация о ставке агента
 *
 * @mixin \App\Models\AgentRate
 *
 * @package App\Http\Resources\Agent
 * @author  yzen.dev
 */
class AgentRateResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'startRate' => $this->start_rate,
            'integratorFactor' => $this->integrator_factor,
            'excess' => $this->excess,
            'typeProduct' => $this->type_product,
            'bankSlug' => $this->bank_slug,
        ];
    }
    
}
