<?php

declare(strict_types=1);

namespace App\Http\Dto\Entity;

class CreateEntityDto
{
    public string $inn;
    public ?string $kpp;
    public ?string $ogrn;
    public ?string $phone = null;
    public ?string $fullName = null;
    public ?string $shortName = null;
    public ?string $regionCode;
    public ?string $address;
}
