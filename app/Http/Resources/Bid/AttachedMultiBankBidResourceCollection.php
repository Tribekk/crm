<?php

namespace App\Http\Resources\Bid;

use App\Models\Bids\Bid;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AttachedMultiBankBidResourceCollection extends ResourceCollection
{

    public function __construct(
        mixed        $resource,
        private ?Bid $bid = null,
    )
    {
        parent::__construct($resource);
    }

    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        $result = [];

        /** @var Bid $bid */
        foreach ($this->collection as $bid) {
            $result[] = new AttachedMultiBankBidResource($bid);
        }

        return $result;
    }
}
