<?php

namespace App\Http\Resources\Document;

use Illuminate\Http\Resources\Json\JsonResource;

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
