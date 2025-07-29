<?php

namespace App\Http\Resources\Document;

use App\Enums\Document\DocumentObjectEnum;
use App\Enums\Document\DocumentTypeEnum;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'id' => $this->document->id,
            'method' => $this->document->method,
            'after_document_id' => $this->document->after_document_id,
            'rule_framework_agreement' => $this->document->rule_framework_agreement,
            'object' => $this->document->object,
            'object_title' => DocumentObjectEnum::from($this->document->object)->getTitle(),
            'type' => $this->document->type,
            'type_title' => DocumentTypeEnum::from($this->document->type)->getTitle(),
            'title' => $this->document->title,
            'priority' => $this->document->priority,
            'object_count' => $this->document->objects->count()
        ];
    }
}
