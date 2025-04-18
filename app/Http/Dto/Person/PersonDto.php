<?php

declare(strict_types=1);

namespace App\Http\Dto\Person;

use Carbon\Carbon;

class PersonDto
{
    public ?string $id = null;
    public ?string $lastName = null;
    public ?string $firstName = null;
    public ?string $middleName = null;
    public ?Carbon $birthDate = null;
    public ?string $address = null;
}
