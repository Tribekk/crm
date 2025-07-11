<?php

declare(strict_types=1);

namespace App\Source\EgrulItsoftRu\Dto\FounderDto;

use App\Enums\FounderTypeEnum;
use Carbon\Carbon;

class FounderDto
{
    public FounderTypeEnum $type = FounderTypeEnum::PERSON;
    public bool $hidden = false;
    public OrganizationDto|null $organization = null;
    public PersonDto|null $person = null;
    public Carbon|null $dateStart = null;
    public float|null $shareSum = null;
    public float|null $sharePercent = null;
}
