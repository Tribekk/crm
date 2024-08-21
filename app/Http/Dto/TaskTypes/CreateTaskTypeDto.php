<?php

namespace App\Http\Dto\TaskTypes;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CreateTaskTypeDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
}
