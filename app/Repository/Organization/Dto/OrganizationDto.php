<?php

declare(strict_types=1);

namespace App\Repository\Organization\Dto;

class OrganizationDto
{
    public string $title;
    public string $inn;
    public string $ogrn;
    public string|null $entityId = null;
    public int $vat = 0;
    public array $profileTypes = [];
}
