<?php

declare(strict_types=1);

namespace App\Http\Dto\Entity;

use App\Enums\FounderTypeEnum;

class EntityDirectorDto
{
    public FounderTypeEnum $type = FounderTypeEnum::PERSON;
    public ?string $position = null;
    public ?string $powerDocument = null;
    public EntityDirectorPersonDto|null $person = null;
    public EntityDirectorCompanyDto|null $company = null;
}
