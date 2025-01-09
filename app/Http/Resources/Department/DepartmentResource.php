<?php

namespace App\Http\Resources\Department;

use App\Http\Resources\User\UserShortResources;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{
    public function __construct(
        private readonly Department $department
    )
    {
        parent::__construct($department);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->department->id,
            'title' => $this->department->title,
            'leader_fio' => $this->department->leader->fio ?? null,
            'leader_user_id' => $this->department->leader_user_id,
            'is_managers' => $this->department->is_managers,
            'is_analysts' => $this->department->is_analysts,
            'curators' => UserShortResources::collection($this->department->curators),
        ];
    }
}
