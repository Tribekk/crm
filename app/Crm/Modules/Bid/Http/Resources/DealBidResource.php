<?php

namespace App\Crm\Modules\Bid\Http\Resources;

use App\Crm\Models\CrmDealBid;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class DealBidResource extends JsonResource
{
    public function __construct(
        private readonly CrmDealBid $bid,
    )
    {
        parent::__construct($bid);
    }

    public function toArray(Request $request): array
    {
        return [
            'bid_id' => $this->bid->bid_id,
            'link' => $this->bid->link,
            'sum' => $this->bid->sum,
            'dateFinish' => $this->bid->dateFinish,
            'purchase' => $this->bid->purchase,
            'product' => $this->bid->product,
            'type' => $this->bid->type,
            'banks' => DealBidStatusResource::collection($this->bid->statuses)->groupBy('bank_slug'),
        ];
    }
}
