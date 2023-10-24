<?php

namespace App\Service\Bid\Anketa\Fields\Sources\Contracts;

use Illuminate\Support\Collection;

/**
 *
 */
interface ISource
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function getData(): Collection;
}
