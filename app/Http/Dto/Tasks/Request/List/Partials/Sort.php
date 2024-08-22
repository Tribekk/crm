<?php

namespace App\Http\Dto\Tasks\Request\List\Partials;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Sort implements Arrayable
{
    use ArrayableDTO;

    public string $direction = 'desc';
    public string $column = 'plannedDate';
}
