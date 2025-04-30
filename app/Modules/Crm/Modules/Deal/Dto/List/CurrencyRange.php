<?php

namespace App\Modules\Crm\Modules\Deal\Dto\List;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CurrencyRange implements Arrayable
{
    use ArrayableDTO;

    public float|int|null $from = null;
    public float|int|null $to = null;
}
