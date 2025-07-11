<?php

namespace App\Service\CompanySearch\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DirectorPersonDto implements Arrayable
{
    use ArrayableDTO;
    public string|null $firstName = null;
    public string|null $lastName = null;
    public string|null $middleName = null;
}
