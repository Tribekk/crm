<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssignableUserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'email' => $this->resource->email,
            'fio' => $this->resource->fio,
            'department' => [
                'id' => $this->resource->department_id ?? null,
                'title' => $this->resource->department_name ?? null,
            ],
        ];
    }
}
