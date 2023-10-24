<?php

namespace App\Service\Bid\PackageOfDocuments\Adapters\Single;


use App\Service\Bid\PackageOfDocuments\Document;

class BidAdditionalDocumentsAdapter extends BidDocumentAdapter
{

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function checkLoad(Document $packageDocument): Document
    {
        return $packageDocument;
    }
}
