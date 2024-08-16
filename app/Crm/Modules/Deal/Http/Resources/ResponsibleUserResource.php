<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResponsibleUserResource extends JsonResource
{
    public function __construct(
        private readonly User $user,
    )
    {
        parent::__construct($user);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->user->id,
            'email' => $this->user->email,
            'fio' => $this->user->fio,
        ];
    }
}
