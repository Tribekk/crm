<?php

namespace App\Modules\Tasks\Dto\Request\List\Partials;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Sort implements Arrayable
{
    use ArrayableDTO;

    public string $direction = 'desc';
    public string $column = 'plannedDate';
}
