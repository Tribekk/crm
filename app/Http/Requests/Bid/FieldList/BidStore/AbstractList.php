<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use Illuminate\Support\Collection;
use App\Http\Requests\Bid\BidStoreRequest;

abstract class AbstractList
{
    /**
     * @param \App\Http\Requests\Bid\BidStoreRequest $request
     */
    public function __construct(
        protected BidStoreRequest $request
    ) {
    }
    
    /**
     * @return \Illuminate\Support\Collection
     */
    abstract public function get(): Collection;
}
