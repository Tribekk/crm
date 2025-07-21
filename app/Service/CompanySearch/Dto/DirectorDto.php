<?php

namespace App\Service\CompanySearch\Dto;

use App\Enums\FounderTypeEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DirectorDto implements Arrayable
{
    use ArrayableDTO;

    public FounderTypeEnum $type = FounderTypeEnum::PERSON;
    public string|null $position = null;
    public string|null $powerDocument = null;
    public DirectorPersonDto|null $person = null;
    public DirectorCompanyDto|null $company = null;
}
