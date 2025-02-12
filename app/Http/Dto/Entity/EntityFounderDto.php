<?php

declare(strict_types=1);

namespace App\Http\Dto\Entity;

use App\Enums\PersonDocumentTypeEnum;

class EntityFounderDto
{
    public string $inn;
    public ?string $country = null;
    public ?string $firstName = null;
    public ?string $lastName = null;
    public ?string $middleName = null;
    public string $documentType = PersonDocumentTypeEnum::PASSPORT->value;
    public ?string $documentSeries = null;
    public ?string $documentNumber = null;
    public ?string $documentDate = null;
    public ?string $documentCode = null;
    public ?string $documentIssued = null;
    public float|null $share = null;
    public bool $removable = false;
}
