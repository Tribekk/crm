<?php

namespace App\Service\CompanySearch\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DirectorCompanyDto implements Arrayable
{
    use ArrayableDTO;
    public string|null $fullName = null;
    public string|null $inn = null;
}
