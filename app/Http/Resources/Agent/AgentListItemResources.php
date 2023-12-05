<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentListItemResources
 *
 * Сокращенная информация о агенте
 *
 * @mixin \App\Models\AgentUser
 *
 * @package App\Http\Resources\Agent
 * @author  yzen.dev
 */
class AgentListItemResources extends JsonResource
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
            'birthDate' => $this->birth_date,
            'comment' => $this->comment,
            'banks' => $this->banks,
            'products' => $this->products,
            'monthSum' => $this->month_sum,
            'tags' => json_decode($this->tags, true),
            'active' => $this->created,
            'released' => $this->released,
            'priorityStatus' => $this->priority_status,
        ];
    }

}
