<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use App\Http\Requests\Bid\BidStoreRequest;
use Illuminate\Support\Collection;

abstract class AbstractList
{
    /**
     * @param BidStoreRequest $request
     */
    public function __construct(
        protected BidStoreRequest $request
    )
    {
    }

    /**
     * @return Collection
     */
    abstract public function get(): Collection;
}
