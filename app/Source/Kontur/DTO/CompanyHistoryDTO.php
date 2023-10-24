<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

use Illuminate\Support\Collection;

class CompanyHistoryDTO
{
    /** @var \Illuminate\Support\Collection */
    public Collection $individuals;
    
    /** @var \Illuminate\Support\Collection */
    public Collection $kpps;
    
    /**
     * construct.
     */
    public function __construct()
    {
        $this->individuals = collect();
        $this->kpps = collect();
    }
    
    /**
     * @return bool
     */
    public function isEmptyIndividuals(): bool
    {
        return $this->individuals->isEmpty();
    }
    
    /**
     * @return bool
     */
    public function isEmptyKpps(): bool
    {
        return $this->kpps->isEmpty();
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
