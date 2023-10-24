<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

class EntityCompanyDataDTO
{
    public string $entity_inn = '';
    public string $entity_full_name = '';
    public string $entity_short_name = '';
    public string $legal_form = '';
    public ?string $entity_ogrn;
    public ?string $entity_ogrnip;
    public ?string $entity_kpp;
    public ?string $entity_okpo;
    public ?string $entity_okato;
    public ?string $entity_oktmo;
    public ?string $entity_okopf;
    public ?string $entity_okved;
    public ?string $date_of_reg;
    public ?string $date_creation;
    public ?string $entity_address;
    public ?string $entity_region_code;
    public ?string $individual_fio;
    public ?string $individual_position;
    public ?array $licenses;
    public CompanyStatusDTO $entity_status;
    
    /**
     * Привести к классу CompanyDataDTO
     *
     * @param mixed $args
     */
    public function transform(mixed $args)
    {
        if (!is_a($args, CompanyDataDTO::class)) {
            return;
        }
        $this->entity_inn = $args->inn;
        $this->entity_full_name = $args->fullName;
        $this->entity_short_name = $args->shortName;
        if ($args->isIP()) {
            $this->entity_ogrnip = $args->ogrn;
        } else {
            $this->entity_ogrn = $args->ogrn;
        }
        $this->entity_kpp = $args->kpp;
        $this->entity_okpo = $args->okpo;
        $this->entity_okato = $args->okato;
        $this->entity_oktmo = $args->oktmo;
        $this->entity_okopf = $args->okopf;
        $this->entity_okved = $args->okved;
        $this->date_of_reg = $args->registrationDate->format('Y-m-d');
        $this->date_creation = $args->createdDate->format('Y-m-d');
        $this->entity_status = $args->status;
        $this->entity_address = $args->address;
        $this->entity_region_code = $args->regionCode;
        $this->individual_fio = $args->individual->fio;
        $this->individual_position = $args->individual->position;
        $this->licenses = null;
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
