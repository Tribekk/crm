<?php

namespace App\Repository\Position;

use App\Models\Position;
use App\Repository\BaseAbstract;
use Illuminate\Support\Collection;

class PositionRepository extends BaseAbstract
{
    public function __construct(Position $position)
    {
        parent::__construct($position);
    }

    public function all(): Collection
    {
        return $this->model
            ->orderBy('title')
            ->get();
    }
}
