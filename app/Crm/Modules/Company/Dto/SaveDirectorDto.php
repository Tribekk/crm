<?php

namespace App\Crm\Modules\Company\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveDirectorDto implements Arrayable
{
    use ArrayableDTO;

    public string $first_name;
    public string $last_name;
    public string $middle_name;
    public string $position;
    public string $power_document;
}
