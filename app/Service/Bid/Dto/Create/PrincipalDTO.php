<?php

declare(strict_types=1);

namespace App\Service\Bid\Dto\Create;

class PrincipalDTO
{
    public string $inn;
    public ?string $kpp = null;
    public string $ogrn;
    public ?string $phone = null;
    public string $fullName;
    public ?string $shortName;
    public ?string $regionCode;
}
