<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

class ShareDTO
{
    public float $sum = 0.0;
    public ?float $percentagePlain;
    public ?float $percentageNominator;
    public ?float $percentageDenominator;
    
    /**
     * Привести к классу ShareDTO
     *
     * @param $args
     *
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        $this->sum = $args->sum ?? 0.0;
        $this->percentagePlain = $args->percentagePlain ?? null;
        $this->percentageNominator = $args->percentageNominator ?? null;
        $this->percentageDenominator = $args->percentageDenominator ?? null;
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
