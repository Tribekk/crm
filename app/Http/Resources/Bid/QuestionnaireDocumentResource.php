<?php

namespace App\Http\Resources\Bid;

use Illuminate\Http\Resources\Json\JsonResource;

class QuestionnaireDocumentResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var \App\Service\PackageOfDocuments\Document $document */
        $document = $this->resource;

        if (in_array($document->name, ['doc_anketa', 'doc_credit_history_consent'])) {
            $document->bankSlugs = [$document->originalBankSlug];
        }

        return (array)$document;
    }
}
