<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{
    public function __construct(
        private readonly Department $department,
    )
    {
        parent::__construct($this->department);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->department->id,
            'title' => $this->department->title,
        ];
    }
}
