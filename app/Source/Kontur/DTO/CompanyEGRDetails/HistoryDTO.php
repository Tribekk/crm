<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use ClassTransformer\ClassTransformer;

class HistoryDTO
{
    public Collection $founders;
    public Collection $shareholders;
    public Collection $statedCapitals;
    
    /**
     * constructor.
     */
    public function __construct()
    {
        $this->founders = new Collection();
        $this->shareholders = new Collection();
        $this->statedCapitals = new Collection();
    }
    
    /**
     * Привести к классу HistoryDTO
     *
     * @param $args
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        
        // Уставной капитал
        $this->statedCapitals = self::getStatedCapitals($args->statedCapitals ?? []);
        
        // Учредители
        $this->founders = self::getFounders($args->foundersUL ?? [], 'UL');
        $this->founders = $this->founders->merge(self::getFounders($args->foundersFL ?? []));
    
        // Акционеры
        $this->shareholders = self::getShareholders($args->shareholders->shareholdersUL ?? [], 'UL');
        $this->shareholders = $this->shareholders->merge(self::getShareholders($args->shareholders->shareholdersFL ?? []));
    }
    
    /**
     * Получить учредителей
     *
     * @param array  $founders
     * @param string $type
     *
     * @return \Illuminate\Support\Collection
     */
    private static function getFounders(array $founders, string $type = 'FL'): Collection
    {
        $result = new Collection();
        foreach ($founders as $founder) {
            $founder->type = $type;
            $result->push(ClassTransformer::transform(FounderDTO::class, $founder));
        }
        return $result;
    }
    
    /**
     * Получить уставной капитал
     *
     * @param array $statedCapitals
     *
     * @return \Illuminate\Support\Collection
     */
    private static function getStatedCapitals(array $statedCapitals): Collection
    {
        $result = new Collection();
        foreach ($statedCapitals as $statedCapital) {
            $result->push(ClassTransformer::transform(StatedCapitalDTO::class, $statedCapital));
        }
        return $result;
    }
    
    /**
     * Получить акционеров
     *
     * @param array  $shareholders
     * @param string $type
     *
     * @return \Illuminate\Support\Collection
     */
    private static function getShareholders(array $shareholders, string $type = 'FL'): Collection
    {
        $result = new Collection();
        foreach ($shareholders as $shareholder) {
            $shareholder->type = $type;
            $result->push(ClassTransformer::transform(ShareholderDTO::class, $shareholder));
        }
        return $result;
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
