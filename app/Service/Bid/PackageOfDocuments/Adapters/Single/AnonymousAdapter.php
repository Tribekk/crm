<?php

namespace App\Service\Bid\PackageOfDocuments\Adapters\Single;

use App\Service\Bid\PackageOfDocuments\Document;

class AnonymousAdapter implements IAdapter
{

    public function checkLoad(Document $packageDocument): Document
    {
        return $packageDocument;
    }

    public function checkSign(Document $packageDocument): Document
    {
        return $packageDocument;
    }

    public function fillContent(Document $packageDocument): Document
    {
        return $packageDocument;
    }

    public function generate(Document $packageDocument): Document
    {
        return $packageDocument;
    }
}
