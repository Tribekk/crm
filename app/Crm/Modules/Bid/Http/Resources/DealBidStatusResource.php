<?php

namespace App\Crm\Modules\Bid\Http\Resources;

use App\Crm\Models\CrmDealBid;
use App\Crm\Models\CrmDealBidStatus;
use App\Enums\BidStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealBidStatusResource extends JsonResource
{
    public function __construct(
        private readonly CrmDealBidStatus $status,
    )
    {
        parent::__construct($status);
    }

    public function toArray(Request $request): array
    {
        return [
            'bid_id' => $this->status->bid_id,
            'bank_slug' => $this->status->bank_slug,
            'created_at' => $this->status->created_at,
            'status' => $this->status->status,
            'status_label' => BidStatusEnum::from($this->status->status)->getTitle(),
        ];
    }
}
