<?php

namespace App\Http\Dto\Department;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class UpdateDepartmentDto implements Arrayable
{
    use ArrayableDTO;

    public string|null $title;
    public string|null $leaderId;
}
