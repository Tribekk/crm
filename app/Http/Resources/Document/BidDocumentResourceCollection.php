<?php

namespace App\Http\Resources\Document;

use App\Models\Bids\Bid;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;

class BidDocumentResourceCollection extends ResourceCollection
{
    public function __construct(
        mixed        $resource,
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
        $collection = new Collection();

        /** @var Bid $bid */
        foreach ($this->collection as $item) {
            $collection->push(new BidDocumentResource($item));
        }
        $collection = $this->collection->groupBy('type');

        return $collection->toArray();
    }
}
