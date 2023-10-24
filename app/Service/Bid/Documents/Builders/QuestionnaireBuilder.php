<?php

namespace App\Service\Bid\Documents\Builders;

use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Document as PackageDocument;
use App\Service\Bid\PackageOfDocuments\Questionnaire\QuestionnairePackage;
use App\Service\Bid\PackageOfDocuments\Questionnaire\DynamicQuestionnairePackage;
use App\Service\Bid\PackageOfDocuments\Questionnaire\Banks\BankQuestionnairePackage;
use Illuminate\Support\Collection;

/**
 * Билдер для формирования списка документов для отображения в Анкете, в разделе Документы
 */
class QuestionnaireBuilder extends AbstractBuilder
{

    /**
     * @return QuestionnaireBuilder

     */
    public function build(): self
    {
        $package = new QuestionnairePackage($this->bid);
        if ($this->bankSlugs !== null) {
            $package = $package->forBanks($this->bankSlugs);
        }

        $collection = $package->getCollection()
            ->checkLoad()
            ->checkSign()
            ->applyQuestionnaireSorting()
            ->filter(function (PackageDocument $document) {
                return $document->section !== 'optional' || !!$document->comment;
            });

        $this->agentCollection = new Collection(['package' => $collection]);

        $additionalCollection = (new BankQuestionnairePackage($this->bid))->getCollection()->generate()->checkLoad()->checkSign();
        $this->agentCollection->put('additional', $additionalCollection);

        $dynamicPackage = (new DynamicQuestionnairePackage($this->bid))->getSingleCollection()->checkLoad()->checkSign();
        $this->agentCollection->put('additionalDynamicPackage', $dynamicPackage);

        return $this;
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    public function getClientCollection(): DocumentsCollection
    {
        return new DocumentsCollection($this->agentCollection->flatten(1));
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    public function prepareSigningCollection(): DocumentsCollection
    {
        return $this->getClientCollection();
    }

    /**
     * @param Document $document
     *
     * @return HashTypeEnum
     */
    protected function getHashType(PackageDocument $document): HashTypeEnum
    {
        return HashTypeEnum::HASH_ECP();
    }

}
