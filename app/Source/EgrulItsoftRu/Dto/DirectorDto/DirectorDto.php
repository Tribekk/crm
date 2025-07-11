<?php

declare(strict_types=1);

namespace App\Source\EgrulItsoftRu\Dto\DirectorDto;

use App\Enums\FounderTypeEnum;
use Carbon\Carbon;

class DirectorDto
{
    public FounderTypeEnum $type = FounderTypeEnum::PERSON;
    public OrganizationDto|null $organization = null;
    public PersonDto|null $person = null;
    public Carbon|null $dateStart = null;
}
