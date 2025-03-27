<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTargetUserResource extends JsonResource
{
    public function __construct(
        private readonly User $user,
    )
    {
        parent::__construct($this->user);
    }

    public function toArray(Request $request): array
    {
        return [
            'type' => 'user',
            'id' => $this->user->id,
            'title' => $this->user->fio,
        ];
    }
}
