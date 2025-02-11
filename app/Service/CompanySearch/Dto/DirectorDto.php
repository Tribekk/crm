<?php

namespace App\Service\CompanySearch\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DirectorDto implements Arrayable
{
    use ArrayableDTO;
    public string|null $firstName = null;
    public string|null $lastName = null;
    public string|null $middleName = null;
    public string|null $position = null;
    public string|null $powerDocument = null;
}
