<?php

declare(strict_types=1);

namespace App\Source\EgrulItsoftRu\Dto\DirectorDto;

class PersonDto
{
    public string|null $inn = null;
    public string|null $firstName = null;
    public string|null $lastName = null;
    public string|null $middleName = null;
    public string|null $position = null;
    public string|null $citizenship = null;
}
