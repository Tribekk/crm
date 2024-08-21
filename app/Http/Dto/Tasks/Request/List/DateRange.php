<?php

namespace App\Http\Dto\Tasks\Request\List;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DateRange implements Arrayable
{
    use ArrayableDTO;

    public ?string $from = null;
    public ?string $to = null;
}
