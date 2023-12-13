<?php

namespace App\Http\Resources\Bid;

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
            'id' => $this->id,
            'event' => $this->event,
            'description' => $this->description,
            'properties' => $this->properties,
            'created_at' => $this->created_at
        ];
    }
}
