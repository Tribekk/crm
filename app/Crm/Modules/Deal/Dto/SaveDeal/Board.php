<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Board implements Arrayable
{
    use ArrayableDTO;

    public string $id;
}
