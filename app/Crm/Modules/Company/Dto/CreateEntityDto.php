<?php

namespace App\Crm\Modules\Company\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CreateEntityDto implements Arrayable
{
    use ArrayableDTO;

    public string $id;
    public string $inn;
    public string $ogrn;
}
