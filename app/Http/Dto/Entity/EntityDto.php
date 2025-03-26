<?php

declare(strict_types=1);

namespace App\Http\Dto\Entity;

class EntityDto
{
    public ?string $inn = null;
    public ?string $kpp = null;
    public ?string $ogrn = null;
    public ?string $fullName = null;
    public ?string $shortName = null;
    public ?string $address = null;
    public ?string $contactEmail = null;
    public ?string $contactPhone = null;
    public ?string $contactSite = null;
    public ?string $bankName = null;
    public ?string $bankBik = null;
    public ?string $bankAccountNumber = null;
    public ?string $bankCorrespondentAccount = null;
    public EntityDirectorDto|null $director = null;
    public EntityAccountantDto|null $accountant = null;
}
