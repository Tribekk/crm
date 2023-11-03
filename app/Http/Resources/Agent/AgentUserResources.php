<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentUserResources
 *
 * Сокращенная информация о агенте
 *
 * @mixin \App\Models\AgentUser
 *
 * @package App\Http\Resources\Agent
 * @author  yzen.dev
 */
class AgentUserResources extends JsonResource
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
            'shortName' => $this->short_name,
            'fullName' => $this->full_name,
            'fio' => $this->fio,
        ];
    }
    
}
