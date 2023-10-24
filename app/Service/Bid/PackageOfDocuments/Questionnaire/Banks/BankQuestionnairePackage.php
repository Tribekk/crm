<?php

namespace App\Service\Bid\PackageOfDocuments\Questionnaire\Banks;

use App\Helpers\Helper;
use App\Models\Bids\Bid;
use App\Models\Entity\Person;
use App\Models\Entity\Shareholder;
use App\Service\Bid\Documents\Catalog\ConsentPersonalData;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDocumentAdapter;

class BankQuestionnairePackage extends BankQuestionnairePackageAbstract
{
    /** @var array */
    private array $bankSlugs = [];

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    public function getCollection(): DocumentsCollection
    {
        $this->collection = $this->make();
        return $this->collection;
    }

    /**
     * @return DocumentsCollection
     */
    protected function make(): DocumentsCollection
    {
        $collection = new DocumentsCollection();

        foreach ($this->bid->getRelatedBids() as $bidItem) {
            if ($bidItem->bankSource && !$bidItem->bankSource->documents_additional) {
                continue;
            }
            if (!$this->isConsentRequired($bidItem)) {
                continue;
            }

            $document = new Document();

            $document->name = EnumBankQuestionnaireDocument::CONSENT_PERSONAL_DATA()->getValue();
            $document->title = 'Согласие на обработку КИ для банка ПСБ';
            $document->section = 'consent_personal_data';
            $document->needToSign = true;
            $document->canBeUploaded = false;
            $document->canBeGenerated = true;
            $document->extension = 'pdf';
            $document->generator = ConsentPersonalData::class;
            $document->bankSlugs = $this->bankSlugs;
            $document->setAdapter(new BidDocumentAdapter($bidItem));

            $collection->push($document);
            $this->bankSlugs[] = $bidItem->bank_slug;
        }

        return $collection;
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return bool
     */
    protected function isConsentRequired(Bid $bid): bool
    {
        if (Helper::isIP($bid->principal->inn)) {
            return true;
        }

        $directorBeneficiary = $bid->principal->beneficiaries->first(function (Person $beneficiary) {
            return $beneficiary->inn === ($bid->principal->director->inn ?? null);
        });
        $directorShareholder = $bid->principal->shareholders->first(function (Shareholder $shareholder) {
            return ($shareholder->unit->inn ?? null) === ($bid->principal->director->inn ?? null);
        });

        return $bid->principal->shareholders->count() === 1 && $directorShareholder && $directorBeneficiary;
    }
}
