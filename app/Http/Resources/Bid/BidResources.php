<?php

declare(strict_types=1);

namespace App\Http\Resources\Bid;

use App\Http\Resources\Entity\EntityShortResources;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class BidResources
 *
 * Информация о заявке
 *
 * @mixin \App\Models\Bids\Bid
 *
 * @package App\Http\Resources\API
 * @author yzen.dev
 */
class BidResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {

        return [
            'id' => $this->id,
            'externalId' => $this->external_id,
            'number' => $this->number_request,
            'status' => $this->status,
            'biddingLaw' => $this->bidding_law,
            'bgDays' => $this->bg_days,
            'source' => $this->source,
            'processing_status' => $this->processing_status,
            'autoOffer' => $this->auto_offer,
            'execSum' => $this->exec_sum,
            'principal' => EntityShortResources::make($this->principal),
        ];

    }

}
