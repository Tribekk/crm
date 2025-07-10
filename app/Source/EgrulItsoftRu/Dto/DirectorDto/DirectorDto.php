<?php

declare(strict_types=1);

namespace App\Source\EgrulItsoftRu\Dto\DirectorDto;

use Carbon\Carbon;

class DirectorDto
{
    public string $type = 'PERSON';
    public OrganizationDto|null $organization = null;
    public PersonDto|null $person = null;
    public Carbon|null $dateStart = null;
}
