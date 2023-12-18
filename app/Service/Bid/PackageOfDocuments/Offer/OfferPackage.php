<?php

namespace App\Service\Bid\PackageOfDocuments\Offer;

use App\Enums\Documents\DocumentTypeEnum;
use App\Service\Bid\PackageOfDocuments\AbstractBidPackage;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\Anketa\Dto\DocumentDTO;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDocumentAdapter;

class OfferPackage extends AbstractBidPackage
{
    /**
     * @return DocumentsCollection
     */
    public function getSingleCollection(): DocumentsCollection
    {
        $list = $this->service->getOfferDocumentList($this->bid);
        $collection = $list->map(function (DocumentDTO $documentDTO) {
            $document = new Document([]);
            $document->name = $documentDTO->name;
            $document->title = $documentDTO->title;
            $document->description = $documentDTO->description;
            $document->isRequired = $documentDTO->is_required;
            $document->needToSign = $documentDTO->need_to_sign;
            $document->needToSignBank = $documentDTO->need_to_sign_bank;
            $document->type = DocumentTypeEnum::OFFER();
            $document->setAdapter(new BidDocumentAdapter($this->bid));
            return $document;
        });

        return new DocumentsCollection($collection);
    }
}
