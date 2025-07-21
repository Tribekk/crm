<?php

namespace App\Modules\Analytics\Repository\Analytics\Deals;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Collection;

abstract class AbstractDealAnalyticsRepository
{
    protected string $select = "";

    protected array $totalFields = [];

    /**
     * @param FilterDTO    $filter
     * @param SortDTO|null $sort
     *
     * @return array
     */
    abstract public function analytics(FilterDTO $filter, SortDTO|null $sort = null): array;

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

    protected function managerFilterRaw(FilterDTO $filter): string
    {
        if (!empty($filter->getManagers())) {
            $managers = $filter->getImplodeManagers();
            return " AND crm_deals.manager_user_id IN ($managers) ";
        }
        return '';
    }

    protected function leaderFilterRaw(FilterDTO $filter): string
    {
        if (!empty($filter->getLeaders())) {
            $leaders = $filter->getImplodeLeaders();
            return " AND leader.id IN ($leaders) ";
        }
        return '';
    }

    protected function profileTypeFilterRaw(FilterDTO $filter): string
    {
        if (!empty($filter->getProfileTypes())) {
            $types = $filter->getImplodeProfileTypes();
            return " AND crm_deals.profile_type IN ($types) ";
        }
        return '';
    }

    protected function issuedTypeFilterRaw(FilterDTO $filter): string
    {
        if (!empty($filter->getIssuedTypes())) {
            $types = $filter->getImplodeIssuedTypes();
            return " AND crm_deals.issued_channel IN ($types) ";
        }
        return '';
    }

    /**
     * @param SortDTO|null $sort
     *
     * @return string
     */
    protected function sort(SortDTO|null $sort): string
    {
        return (is_null($sort) || $sort->isEmpty())
            ? ' '
            : ' ORDER BY ' . $sort->getColumn() . ' ' . $sort->getDirection();
    }
}
