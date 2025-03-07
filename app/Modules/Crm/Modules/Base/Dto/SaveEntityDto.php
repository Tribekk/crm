<?php

namespace App\Modules\Crm\Modules\Base\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveEntityDto implements Arrayable
{
    use ArrayableDTO;

    public string $full_name;
    public string $inn;
    public string $ogrn;
}
