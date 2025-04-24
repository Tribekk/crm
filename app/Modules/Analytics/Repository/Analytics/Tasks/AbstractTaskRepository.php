<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Support\Collection;

abstract class AbstractTaskRepository
{
    protected array $totalFields = [];

    protected FilterDTO $filter;
    protected SortDTO $sort;

    public function __construct()
    {
        $this->filter = new FilterDTO();
    }

    abstract public function analytics(): array;

    /**
     * @param FilterDTO $filterDTO
     *
     * @return self
     */
    public function setFilter(FilterDTO $filterDTO): self
    {
        $this->filter = $filterDTO;
        return $this;
    }

    /**
     * @param SortDTO $sortDTO
     *
     * @return self
     */
    public function setSort(SortDTO $sortDTO): self
    {
        $this->sort = $sortDTO;
        return $this;
    }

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

    protected function managerFilterRaw(): string
    {
        if (!empty($this->filter->getManagers())) {
            $managers = $this->filter->getImplodeManagers();
            return " AND tasks.author_id IN ($managers) ";
        }
        return '';
    }

    protected function leaderFilterRaw(): string
    {
        if (!empty($this->filter->getLeaders())) {
            $leaders = $this->filter->getImplodeLeaders();
            return " AND tasks.author_leader_id IN ($leaders)";
        }
        return '';
    }

    protected function analyticFilterRaw(): string
    {
        if (!empty($this->filter->getAnalytics())) {
            $analytics = $this->filter->getImplodeAnalytics();
            return " AND tasks.responsible_id IN ($analytics) ";
        }
        return '';
    }

    protected function curatorFilterRaw(): string
    {
        if (!empty($this->filter->getCurators())) {
            $curators = $this->filter->getImplodeCurators();
            return " AND tasks.responsible_curator_id IN ($curators)";
        }
        return '';
    }

    /**
     * @return string
     */
    protected function sort(): string
    {
        return ($this->sort->isEmpty())
            ? ''
            : 'ORDER BY ' . $this->sort->getColumn() . ' ' . $this->sort->getDirection();
    }
}
