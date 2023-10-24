<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

class CompanyShortDataDTO
{
    public string $inn;
    public ?string $fullName;
    public ?string $shortName;
    public ?string $ogrn;
    public ?string $kpp;
    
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
        $this->inn = $args->inn;
        $this->kpp = $args->kpp;
        $this->ogrn = $args->ogrn;
        $this->fullName = $args->fullName;
        $this->shortName = $args->shortName;
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
