<?php

declare(strict_types=1);

namespace App\Repository;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

abstract class RawAbstract
{

    public function getQuery(): Builder
    {
        return DB::table($this->getTable());
    }

    public function all(): Collection
    {
        return $this->getQuery()->get();
    }

    abstract protected function getTable(): string;
}
