<?php

namespace App\Http\Dto\Department;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CreateDepartmentDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
}
