<?php

namespace App\Service\Bid\PackageOfDocuments\Adapters\Single;

use App\Service\Bid\PackageOfDocuments\Document;

interface IAdapter
{
    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function checkLoad(Document $packageDocument): Document;

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function checkSign(Document $packageDocument): Document;

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function fillContent(Document $packageDocument): Document;

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function generate(Document $packageDocument): Document;

}
