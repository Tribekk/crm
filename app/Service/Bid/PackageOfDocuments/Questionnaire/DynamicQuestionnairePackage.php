<?php

namespace App\Service\Bid\PackageOfDocuments\Questionnaire;

use App\Models\Bids\Bid;
use App\Enums\DocumentTagEnum;
use Illuminate\Support\Facades\File;
use App\Service\Bid\PackageOfDocuments\PackageInterface;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Models\Documents\Document;
use App\Service\Bid\PackageOfDocuments\Document as PackageDocument;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidAdditionalDocumentsAdapter;

class DynamicQuestionnairePackage implements PackageInterface
{
    public function __construct(
        private Bid $bid,
    ) {
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    public function getSingleCollection(): DocumentsCollection
    {
        $collection = new DocumentsCollection();

        foreach ($this->bid->getRelatedBids() as $bidItem) {
            if (!$bidItem->misc->additional_documents_requested) {
                continue;
            }

            $list = $bidItem->documents()->withTag(DocumentTagEnum::ADDITIONAL())->get();

            /** @var Document $document */
            foreach ($list as $document) {
                $packageDocument = new PackageDocument([]);

                $packageDocument->bidId = $bidItem->id;
                $packageDocument->bidNumberRequest = $bidItem->number_request;
                $packageDocument->originalBankSlug = $bidItem->bank_slug;
                $packageDocument->uploaded = $document->uploaded;
                $packageDocument->name = $document->name;
                $packageDocument->title = $document->title;

                // проверяем загружен ли документ в банк
                if (!$document->foreign_identifier) {
                    $packageDocument->canBeDeleted = true;
                }

                if ($document->uploaded) {
                    $packageDocument->path = $document->path;
                    $packageDocument->extension = $document->extension();
                    $packageDocument->cabinet = $document->cabinet;
                    $packageDocument->fileName = File::name($document->path);
                }

                $packageDocument->setAdapter(new BidAdditionalDocumentsAdapter($bidItem));

                $collection->push($packageDocument);
            }
        }

        return $collection;
    }

}
