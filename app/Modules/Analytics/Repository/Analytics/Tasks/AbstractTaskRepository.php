<?php

namespace App\Modules\Analytics\Repository\Analytics\Tasks;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

abstract class AbstractTaskRepository
{
    public function __construct(protected FilterDTO $filter)
    {
    }

    abstract public function analytics(): array;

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
}
