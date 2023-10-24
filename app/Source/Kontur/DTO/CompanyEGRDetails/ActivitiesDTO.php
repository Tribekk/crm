<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;

class ActivitiesDTO
{
    /** @var null|string */
    public ?string $code = null;
    
    /** @var null|string */
    public ?string $text = null;
    
    /** @var null|\DateTime */
    public ?\DateTime $date = null;
    
    /**
     * Привести к классу ActivitiesDTO
     *
     * @param $args
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        $this->code = $args->code ?? null;
        $this->text = $args->text ?? null;
        $this->date = isset($args->date) ? Carbon::createFromFormat('Y-m-d', $args->date) : null;
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
