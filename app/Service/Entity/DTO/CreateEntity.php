<?php

declare(strict_types=1);

namespace App\Service\Entity\DTO;

use App\Enums\EntityTypeEnum;

class CreateEntity
{
    public string $inn;
    public ?string $kpp;
    public ?string $ogrn;
    public ?string $phone = null;
    public ?string $fullName = null;
    public ?string $shortName = null;
    public string $type;
    public ?string $regionCode;
}
