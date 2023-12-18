<?php

namespace App\Service\Bid\Documents\Builders;

use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Document as PackageDocument;
use App\Service\Bid\PackageOfDocuments\Questionnaire\QuestionnairePackage;
use Illuminate\Support\Collection;
use Kreait\Firebase\Exception\AuthException;

/**
 * Формирование списка документов для отображения в Анкете, в разделе Документы
 */
class QuestionnaireBuilder extends AbstractBuilder
{
    /**
     * @return QuestionnaireBuilder
     * @throws AuthException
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

        $this->documents = new Collection(['package' => $collection]);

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
     * @param Document $document
     *
     * @return HashTypeEnum
     */
    protected function getHashType(PackageDocument $document): HashTypeEnum
    {
        return HashTypeEnum::HASH_ECP();
    }

}
