<?php

namespace App\Http\Resources\Document;

use App\Http\Resources\Bid\AttachedMultiBankBidResource;
use App\Models\Bids\Bid;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;

class BidDocumentResource extends JsonResource
{
    /**
     * @param $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            'comment' => $this->resource->comment,
            'type' => $this->resource->type,
            'name' => $this->resource->name,
            'title' => $this->resource->title,
            'description' => $this->resource->description,
            'is_required' => $this->resource->is_required,
            'path' => $this->resource->path,
            'uploaded' => !!$this->resource->path,
            'can_upload' => true,
            'can_generate' => false,
            'can_delete' => true,
        ];
    }
}
