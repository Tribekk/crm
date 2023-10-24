<?php

namespace App\Service\Bid\PackageOfDocuments\Services;

use App\Models\Bids\Bid;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Issue\IssuePackage;
use App\Service\Bid\PackageOfDocuments\Offer\OfferPackage;
use App\Service\Bid\PackageOfDocuments\Questionnaire\QuestionnairePackage;

class PackageService
{
    /**
     * Получить список документов анкеты, которые необходимо загрузить при отсутсвии, либо в связи с наличием комментария банка
     * Либо заново подписать при отсутсвии подписи, или при наличии комментария банка
     *
     * @param \App\Models\Bids\Bid $bid
     *
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function getQuestionnaireRemainingDocuments(Bid $bid): DocumentsCollection
    {
        $package = (new QuestionnairePackage($bid))->getSingleCollection()->checkLoad()->checkSign();

        return $package->filter(function (Document $document) {
            if (!$document->showToAgent) {
                return false;
            }
            return
                $document->hasComment()
                ||
                (
                    ($document->isRequired && !$document->uploaded)
                    ||
                    ($document->needToSign && !$document->signed && $document->uploaded)
                );
        })->values();
    }

    /**
     * @param string $documentName
     *
     * @return null|\App\Service\Bid\PackageOfDocuments\Document
     */
    public function findDocumentByName(Bid $bid, string $documentName): ?Document
    {
        $packages = [
            new QuestionnairePackage($bid),
            new OfferPackage($bid),
            new IssuePackage($bid),
        ];

        /** @var \App\Service\PackageOfDocuments\PackageInterface $package */
        foreach ($packages as $package) {
            $document = $package->getSingleCollection()->getDocumentByName($documentName);
            if ($document !== null) {
                return $document;
            }
        }
        return null;
    }
}
