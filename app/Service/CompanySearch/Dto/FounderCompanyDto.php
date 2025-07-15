<?php

namespace App\Service\CompanySearch\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class FounderCompanyDto implements Arrayable
{
    use ArrayableDTO;
    public string|null $fullName = null;
    public string|null $inn = null;
    public string|null $regionCode = null;
    public string|null $oksm = null;
    public string|null $country = null;
    public string|null $address = null;
    public string|null $registrationCode = null;
    public string|null $registrationAgency = null;
}
