<?php

declare(strict_types=1);

namespace App\Http\Dto\Entity;

class EntityFounderCompanyDto
{
    public string|null $fullName = null;
    public string|null $inn = null;
    public string|null $regionCode = null;
    public string|null $oksm = null;
    public string|null $country = null;
    public string|null $address = null;
    public string|null $registrationCode = null;
    public string|null $registrationAgency = null;
}
