<?php

namespace App\Service\CompanySearch\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class FounderPersonDto implements Arrayable
{
    use ArrayableDTO;
    public string|null $inn = null;
    public string|null $firstName = null;
    public string|null $lastName = null;
    public string|null $middleName = null;
    public string|null $documentType = null;
    public string|null $documentSeries = null;
    public string|null $documentNumber = null;
    public string|null $documentDate = null;
    public string|null $documentCode = null;
    public string|null $documentIssued = null;
    public string|null $birthDate = null;
}
