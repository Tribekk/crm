<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

class CompanyIndividualDTO
{
    public ?string $fio;
    public ?string $position;
    public ?string $inn;
    public ?\DateTime $date;
    public ?\DateTime $firstDate;
    
    /**
     * Привести к классу CompanyIndividualDTO
     *
     * @param mixed $args
     */
    public function transform(mixed $args)
    {
        $this->fio = $args['fio'] ?? null;
        $this->position = $args['position'] ?? null;
        $this->inn = $args['inn'] ?? null;
        $this->date = $args['date'] ?? null;
        $this->firstDate = $args['firstDate'] ?? null;
    }
    
    /**
     * @return bool
     */
    public function isEmpty(): bool
    {
        return empty($this->fio);
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
