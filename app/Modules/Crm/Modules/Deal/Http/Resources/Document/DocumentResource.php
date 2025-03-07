<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources\Document;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class DocumentResource extends JsonResource
{
    public function __construct(
        private readonly Document $document
    )
    {
        parent::__construct($document);
    }

    public function toArray(Request $request): array
    {
        return [
            'document_id' => $this->document->id,
            'title' => $this->document->title,
            'type' => $this->document->type,
            'documents' => DealAccountingDocumentResource::collection($this->document->items ?? new Collection()),
        ];
    }
}
