<?php

namespace App\Http\Resources\Document;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'isRequired' => $this->resource->is_required,
            'files' => new DocumentFileResourceCollection($this->resource->files),
            'uploaded' => !$this->resource->files->isEmpty(),
            'canUpload' => $this->resource->can_upload ?? true,
            'canGenerate' => $this->resource->can_upload ?? true,
            'canDelete' => $this->resource->can_upload ?? true,
        ];
    }
}
