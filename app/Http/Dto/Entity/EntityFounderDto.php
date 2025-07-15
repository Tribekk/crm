<?php

declare(strict_types=1);

namespace App\Http\Dto\Entity;

use App\Enums\FounderTypeEnum;

class EntityFounderDto
{
    public FounderTypeEnum $type = FounderTypeEnum::PERSON;
    public float|null $share = 0;
    public EntityFounderPersonDto|null $person;
    public EntityFounderCompanyDto|null $company;
    public bool $removable = false;
}
