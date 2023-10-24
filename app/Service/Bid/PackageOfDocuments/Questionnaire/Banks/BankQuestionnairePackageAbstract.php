<?php

namespace App\Service\Bid\PackageOfDocuments\Questionnaire\Banks;

use App\Models\Bids\Bid;
use Illuminate\Support\Collection;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;

abstract class BankQuestionnairePackageAbstract
{
    /** @var \App\Models\Bids\Bid */
    protected Bid $bid;

    protected DocumentsCollection $collection;

    /**
     * @param \App\Models\Bids\Bid $bid
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
        $this->collection = new DocumentsCollection();
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    abstract public function getCollection(): DocumentsCollection;

    /**
     * @return Collection
     */
    abstract protected function make(): Collection;
}
