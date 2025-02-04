<?php

namespace App\Crm\Modules\Company\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveDirectorDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $firstName;
    public ?string $lastName;
    public ?string $middleName;
    public ?string $position;
    public ?string $powerDocument;
}
