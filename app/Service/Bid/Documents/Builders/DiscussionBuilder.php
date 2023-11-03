<?php

namespace App\Service\Documents\Bid\Documents\Builders;

use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\IAdapter;
use App\Service\Bid\PackageOfDocuments\Discussion\DiscussionPackage;
use App\Service\Bid\PackageOfDocuments\Discussion\DiscussionSigningPackage;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDiscussionAdapter;
use App\Service\Bid\PackageOfDocuments\Discussion\DiscussionHashedSigningPackage;

class DiscussionBuilder extends AbstractBuilder
{

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \Exception
     */
    public function prepareSigningCollection(): DocumentsCollection
    {
        return (new DiscussionHashedSigningPackage($this->bid))->getSingleCollection();
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \Exception
     */
    public function getClientCollection(): DocumentsCollection
    {
        return (new DiscussionSigningPackage($this->bid))->getSingleCollection();
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \Exception
     */
    public function getSigningCollection(): DocumentsCollection
    {
        return $this->prepareSigningCollection();
    }

    /**
     * @return \App\Service\Documents\Bids\Builders\AbstractBuilder
     * @throws \Exception
     */
    public function build(): AbstractBuilder
    {
        $this->agentCollection = (new DiscussionPackage($this->bid))->getSingleCollection();

        return $this;
    }

}
