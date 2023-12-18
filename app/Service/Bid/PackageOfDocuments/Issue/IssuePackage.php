<?php

namespace App\Service\Bid\PackageOfDocuments\Issue;

use App\Enums\Documents\DocumentTypeEnum;
use App\Service\Bid\PackageOfDocuments\AbstractBidPackage;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDocumentAdapter;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\Anketa\Dto\DocumentDTO;

class IssuePackage extends AbstractBidPackage
{

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function getSingleCollection(): DocumentsCollection
    {
        $list = $this->service->getIssueDocumentList($this->bid);

        $collection = $list->map(function (DocumentDTO $documentDTO) {
            $document = new Document([]);

            $document->name = $documentDTO->name;
            $document->title = $documentDTO->title;
            $document->description = $documentDTO->description;
            $document->isRequired = $documentDTO->is_required;
            $document->needToSign = $documentDTO->need_to_sign;
            $document->needToSignBank = $documentDTO->need_to_sign_bank;
            $document->type = DocumentTypeEnum::ISSUE();
            $document->setAdapter(new BidDocumentAdapter($this->bid));

            # TODO: заполнение остальных полей документа

            return $document;
        });

        return new DocumentsCollection($collection);
    }
}
