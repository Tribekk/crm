<?php

namespace App\Http\Resources\Bid;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BidHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'datetime' => Carbon::parse($this->resource[0]),
            'process' => $this->resource[1],
            'event' => $this->resource[2],
            'data' => json_decode($this->resource[3], JSON_UNESCAPED_UNICODE),
            'info' => json_decode($this->resource[4], JSON_UNESCAPED_UNICODE),
        ];
    }
}
