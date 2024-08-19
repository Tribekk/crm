<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Value implements Arrayable
{
    use ArrayableDTO;

    public ?string $value = null;
}
