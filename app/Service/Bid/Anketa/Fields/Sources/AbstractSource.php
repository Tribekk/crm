<?php

namespace App\Service\Bid\Anketa\Fields\Sources;

use App\Models\Bids\Bid;
use App\Service\Bid\Anketa\Fields\Sources\Contracts\ISource;

abstract class AbstractSource implements ISource
{
    /**
     * @param Bid $bid
     */
    public function __construct(
        protected Bid $bid
    )
    {
    }
}
