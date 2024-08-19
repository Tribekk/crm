<?php

namespace App\Http\Resources\Department;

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
        ];
    }
}
