<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ResponsibleUser implements Arrayable
{
    use ArrayableDTO;

    public string $id;
}
