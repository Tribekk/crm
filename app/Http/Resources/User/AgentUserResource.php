<?php

namespace App\Http\Resources\User;

use App\Crm\Models\CrmEntity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgentUserResource extends JsonResource
{
    public function __construct(
        private readonly User $user
    )
    {
        parent::__construct($this->user);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->user->id,
            'fio' => $this->user->fio,
            'entity' => $this->user->entity ? UserEntityResources::make($this->user->entity) : null
        ];
    }
}
