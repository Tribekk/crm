<?php

namespace App\Service\CompanySearch\Dto;

use App\Enums\FounderTypeEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class FounderDto implements Arrayable
{
    use ArrayableDTO;

    public FounderTypeEnum $type = FounderTypeEnum::PERSON;
    public float|null $share = 0;
    public FounderPersonDto|null $person = null;
    public FounderCompanyDto|null $company = null;
}
