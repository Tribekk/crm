<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskUserResource extends JsonResource
{
    public function __construct(
        private readonly User|null $user,
    )
    {
        parent::__construct($this->user);
    }

    public function toArray(Request $request): array
    {
        return [
            'fio' => $this->user->fio ?? null,
            'id' => $this->user->id ?? null,
        ];
    }
}
