<?php

namespace App\Service\Bid\Documents\Builders;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Models\Documents\Document;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDocumentAdapter;
use App\Service\Bid\PackageOfDocuments\Document as PackageDocument;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Issue\IssuePackage;
use App\Service\Bid\PackageOfDocuments\Offer\OfferPackage;
use App\Service\Bid\PackageOfDocuments\Questionnaire\QuestionnairePackage;
use App\Service\Bid\PackageOfDocuments\Services\PackageService;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use App\Service\Documents\EcpSigning\Utils\OfferHash;
use Illuminate\Support\Collection;

/**
 * Формирование списка документов выдачи
 */
class IssueBuilder extends AbstractBuilder
{
    /**
     * @return $this
     */
    public function build(): self
    {
        $this->documents = new Collection();

        $package = (new IssuePackage($this->bid))->getSingleCollection()->checkLoad()->checkSign();

        $this->documents->put('package', $package);

        return $this;
    }

    /**
     * @return DocumentsCollection
     */
    public function prepareSigningCollection(): DocumentsCollection
    {
        return new DocumentsCollection($this->documents->flatten(1));
    }

    /**
     * @param PackageDocument $document
     *
     * @return HashTypeEnum
     */
    protected function getHashType(PackageDocument $document): HashTypeEnum
    {
        return HashTypeEnum::HASH_ECP();
    }
}
