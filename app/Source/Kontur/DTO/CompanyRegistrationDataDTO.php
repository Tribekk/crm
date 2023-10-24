<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

class CompanyRegistrationDataDTO
{
    public string $inn;
    public string $legalForm;
    public string $kpp;
    public ?string $fullName;
    public ?string $shortName;
    public ?string $ogrn;
    public ?string $ogrnip;
    public ?string $okpo = null;
    public ?string $okved = null;
    public ?string $okato = null;
    public ?string $dateOfReg = null;
    public ?string $dateCreation = null;
    public ?string $address = null;
    public ?string $headFio = null;
    public ?string $headPosition = null;
    
    /**
     * Привести к классу CompanyDataDTO
     *
     * @param mixed $args
     *
     * @return CompanyRegistrationDataDTO
     */
    public function transform(mixed $args): self
    {
        if (!is_a($args, CompanyDataDTO::class)) {
            return new self();
        }
        $this->inn = $args->inn;
        $this->legalForm = $args->legalForm;
        $this->kpp = $args->kpp ?? '';
        $this->ogrn = $args->ogrn;
        $this->ogrnip = $args->ogrn;
        $this->fullName = $args->fullName;
        $this->shortName = $args->shortName;
        $this->okpo = $args->okpo;
        $this->okved = $args->okved;
        $this->okato = $args->okato;
        $this->address = $args->address;
        $this->headFio = $args->individual->fio;
        $this->headPosition = $args->individual->position;
        $this->dateOfReg = $args->registrationDate->format('Y-m-d');
        $this->dateCreation = $args->createdDate->format('Y-m-d');
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
