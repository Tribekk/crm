<?php

declare(strict_types=1);

namespace App\Http\Dto\Entity;

use App\Http\Dto\Address\AddressDto;
use App\Http\Dto\Contact\ContactDto;
use Illuminate\Support\Collection;

class EntityDto
{
    public ?string $id = null;
    public ?string $inn = null;
    public ?string $kpp = null;
    public ?string $ogrn = null;
    public ?string $fullName = null;
    public ?string $shortName = null;
    public ?string $address = null;
    public ?AddressDto $addressData = null;
    public ?string $registrationDate = null;
    public ?string $contactEmail = null;
    public ?string $contactPhone = null;
    public ?string $bankName = null;
    public ?string $bankBik = null;
    public ?string $bankAccountNumber = null;
    public ?string $bankCorrespondentAccount = null;
    public EntityDirectorDto|null $director = null;
    public EntityAccountantDto|null $accountant = null;
    /** @var Collection<EntityFounderDto> */
    public Collection $founders;
    /** @var Collection<ContactDto> */
    public Collection $contacts;
    public bool $removable = false;

    public function __construct()
    {
        $this->contacts = new Collection();
        $this->founders = new Collection();
    }
}
