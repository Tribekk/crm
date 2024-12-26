<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Collection;

abstract class AbstractDealAnalyticsRepository
{
    protected string $select = "";

    protected array $totalFields = [];

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    abstract public function analytics(FilterDTO $filter): array;

    /**
     * @param Collection $items
     *
     * @return array
     */
    protected function getTotal(Collection $items): array
    {
        $total = [];
        foreach ($this->totalFields as $field) {
            $total[$field] = $this->totalCalc($field, $items);
        }
        return $total;
    }

    /**
     * @param string     $field
     * @param Collection $items
     *
     * @return int|float
     */
    protected function totalCalc(string $field, Collection $items): int|float
    {
        return $items->sum($field);
    }
}
