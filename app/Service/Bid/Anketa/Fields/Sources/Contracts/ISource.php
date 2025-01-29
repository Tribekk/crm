<?php

namespace App\Service\Bid\Anketa\Fields\Sources\Contracts;

use Illuminate\Support\Collection;

/**
 *
 */
interface ISource
{
    /**
     * @return Collection
     */
    public function getData(): Collection;
}
