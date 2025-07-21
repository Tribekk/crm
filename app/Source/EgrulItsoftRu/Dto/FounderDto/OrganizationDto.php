<?php

namespace App\Source\EgrulItsoftRu\Dto\FounderDto;

use Carbon\Carbon;

class OrganizationDto
{
    public string|null $inn = null;
    public string|null $ogrn = null;
    public string|null $fullName = null;
    public string|null $regionCode = null;
    public string|null $oksm = null;
    public string|null $country = null;
    public string|null $address = null;
    public string|null $registrationCode = null;
    public string|null $registrationAgency = null;
}
