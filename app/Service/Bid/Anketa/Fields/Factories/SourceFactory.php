<?php

namespace App\Service\Bid\Anketa\Fields\Factories;

use App\Models\Bids\Bid;
use App\Service\Bid\Anketa\Fields\Sources\Contracts\ISource;
use App\Service\Bid\Anketa\Fields\Sources\DictionarySource;

class SourceFactory
{
    /**
     * @param Bid $bid
     * @param null|array $periods
     *
     * @return ISource
     */
    public static function getInstance(Bid $bid, ?array $periods = null): ISource
    {
        $source = (new DictionarySource($bid));
        $source->setPeriods($periods);

        return $source;
    }
}
