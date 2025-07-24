<?php

namespace App\Service\CompanySearch\Dto;

use App\Enums\CompanySourceEnum;
use App\Http\Dto\Address\AddressDto;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class CompanyDto implements Arrayable
{
    use ArrayableDTO;

    public string $id;
    public string $inn;
    public string|null $kpp = null;
    public string|null $ogrn = null;
    public string|null $fullName = null;
    public string|null $shortName = null;
    public string|null $address = null;
    public AddressDto|null $addressData = null;
    public string|null $contactPhone = null;
    public string|null $contactEmail = null;
    public string|null $registrationDate = null;
    public DirectorDto|null $director = null;
    /** @var Collection<FounderDto> $founders */
    public Collection $founders;
    public CompanySourceEnum $source = CompanySourceEnum::CRM_COMPANY;
    public bool $hasPaidDeal = false;

    public function __construct()
    {
        $this->founders = new Collection();
    }

    /**
     * @param CompanyDto $dto
     *
     * @return $this
     */
    public function merge(CompanyDto $dto): static
    {
        $this->kpp = $this->kpp ?? $dto->kpp;
        $this->ogrn = $this->ogrn ?? $dto->ogrn;
        $this->fullName = $this->fullName ?? $dto->fullName;
        $this->shortName = $this->shortName ?? $dto->shortName;
        $this->address = $this->address ?? $dto->address;
        $this->contactPhone = $this->contactPhone ?? $dto->contactPhone;
        $this->contactEmail = $this->contactEmail ?? $dto->contactEmail;
        $this->registrationDate = $this->registrationDate ?? $dto->registrationDate;
        $this->director = $this->director ?? $dto->director;
        $this->founders = $this->founders->isNotEmpty() ? $this->founders : $dto->founders;
        return $this;
    }

    public function hasEmpty(): bool
    {
        return empty($this->kpp)
            || empty($this->ogrn)
            || empty($this->fullName)
            || empty($this->shortName)
            || empty($this->address)
            || empty($this->registrationDate)
            || empty($this->director)
            || $this->founders->isEmpty();
    }
}
