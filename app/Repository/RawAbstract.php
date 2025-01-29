<?php

declare(strict_types=1);

namespace App\Repository;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

abstract class RawAbstract
{

    public function all(): Collection
    {
        return $this->getQuery()->get();
    }

    public function getQuery(): Builder
    {
        return DB::table($this->getTable());
    }

    abstract protected function getTable(): string;
}
