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
        $bidDocument = [
            'id' => $this->resource->id,
            'comment' => $this->resource->comment,
            'type' => $this->resource->type,
            'name' => $this->resource->name,
            'title' => $this->resource->title,
            'description' => $this->resource->description,
            'isRequired' => $this->resource->is_required,
            'files' => new DocumentFileResourceCollection($this->resource->files),
            'uploaded' => !$this->resource->files->isEmpty(),
            'isIndividual' => $this->resource->is_individual,
        ];
        if (!is_null($this->resource->can_upload)) {
            $bidDocument['canUpload'] = $this->resource->can_upload;
        }
        if (!is_null($this->resource->can_generate)) {
            $bidDocument['canGenerate'] = $this->resource->can_generate;
        }
        if (!is_null($this->resource->can_delete)) {
            $bidDocument['canDelete'] = $this->resource->can_delete;
        }
        return $bidDocument;
    }
}
