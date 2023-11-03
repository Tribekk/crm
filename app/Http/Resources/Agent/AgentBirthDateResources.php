<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentBirthDateResources
 *
 * Сокращенная информация о агенте
 *
 * @mixin \App\Models\User
 * @mixin \App\Models\Entity
 *
 * @package App\Http\Resources\Agent
 * @author  yzen.dev
 */
class AgentBirthDateResources extends JsonResource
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
            'fio' => $this->fio,
            'shortName' => $this->short_name,
            'fullName' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'birthDate' => $this->birth_date,
        ];
    }
    
}
