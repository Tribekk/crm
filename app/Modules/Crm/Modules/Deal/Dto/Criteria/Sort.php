<?php

namespace App\Modules\Crm\Modules\Deal\Dto\Criteria;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Sort implements Arrayable
{
    use ArrayableDTO;

    public string $direction = 'desc';
    public string $column = 'created_at';
}
