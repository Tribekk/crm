<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use ClassTransformer\ClassTransformer;

class FounderDTO
{
    public string $type = '';
    public string $fullName = '';
    public string $inn = '';
    public ?string $ogrn = null;
    public ?ShareDTO $share = null;
    public ?\DateTime $date;
    public ?\DateTime $firstDate;
    
    /**
     * Привести к классу FounderDTO
     *
     * @param $args
     *
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        
        $this->type = $args->type ?? 'FL';
        $this->fullName = $args->fio ?? $args->fullName ?? '';
        $this->inn = $args->innfl ?? $args->inn ?? '';
        $this->ogrn = $args->ogrn ?? null;
        $this->share = $args->share ? ClassTransformer::transform(ShareDTO::class, $args->share) : null;
        $this->date = isset($args->date) ? Carbon::createFromFormat('Y-m-d', $args->date) : null;
        $this->firstDate = isset($args->firstDate) ? Carbon::createFromFormat('Y-m-d', $args->firstDate) : null;
    }
    
    /**
     * Получить тип учредителя
     *
     * @return bool
     */
    public function isFL(): bool
    {
        return $this->type === 'FL';
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
