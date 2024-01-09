<?php

namespace App\Http\Resources\Document;

use App\Http\Resources\Bid\AttachedMultiBankBidResource;
use App\Models\Bids\Bid;
use App\Models\Documents\DocumentFile;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class DocumentFileResource extends JsonResource
{
    /**
     * @param $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'name' => $this->resource->name,
            'title' => $this->resource->title,
            'created_at' => $this->resource->created_at,
        ];
    }
}
