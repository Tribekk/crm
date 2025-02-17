<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Models\User\AgentUser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentListItemResources
 *
 * Сокращенная информация о агенте
 *
 * @mixin AgentUser
 *
 * @package App\Http\Resources\Agent
 * @author  yzen.dev
 */
class AgentListItemResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'inn' => $this->inn ?? null,
            'fio' => $this->fio,
            'shortName' => $this->short_name,
            'fullName' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'activity' => $this->activity,
            'blocked' => $this->is_blocked,
            'createdAt' => $this->created_at,
            'managerId' => $this->manager_id,
            'curatorFio' => $this->curator_fio,
            'active' => $this->created,
            'released' => $this->released,
            'birthDate' => $this->birth_date,
        ];
    }

}
