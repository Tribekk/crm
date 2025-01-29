<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

use DateTime;

class CompanyKppDTO
{
    public ?string $kpp;
    public ?DateTime $date;

    /**
     * Привести к классу CompanyKppDTO
     *
     * @param mixed $args
     *
     */
    public function transform(mixed $args)
    {
        $this->kpp = $args['kpp'] ?? null;
        $this->date = $args['date'] ?? null;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }

}
