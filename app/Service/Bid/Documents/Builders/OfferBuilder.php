<?php

namespace App\Service\Bid\Documents\Builders;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Models\Documents\Document;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDocumentAdapter;
use App\Service\Bid\PackageOfDocuments\Document as PackageDocument;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Offer\OfferPackage;
use App\Service\Bid\PackageOfDocuments\Questionnaire\Banks\BankQuestionnairePackage;
use App\Service\Bid\PackageOfDocuments\Questionnaire\QuestionnairePackage;
use App\Service\Bid\PackageOfDocuments\Services\PackageService;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use App\Service\Documents\EcpSigning\Utils\OfferHash;
use Illuminate\Support\Collection;

class OfferBuilder extends AbstractBuilder
{

    /**
     * @return $this
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function build(): self
    {
        $this->agentCollection = new Collection();

        $packageService = new PackageService();

        $package = (new OfferPackage($this->bid))->getSingleCollection()->checkLoad()->checkSign();
        $remainingList = $packageService->getQuestionnaireRemainingDocuments($this->bid);

        $this->agentCollection->put('package', $package);
        $this->agentCollection->put('remainingList', $remainingList);

        return $this;
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function prepareSigningCollection(): DocumentsCollection
    {
        $list = $this->getClientCollection();

        # Дополнительные документы
        if ($this->bid->extended->consent_received) {
            $list = $list->merge((new BankQuestionnairePackage($this->bid))->getCollection()->generate()->checkLoad());
        }

        # Докидываем анкеты со смежных заявок, если заявки с признаком Авто и на статусе Согласование
        /** @var Bid $bidItem */
        foreach ($this->bid->adjacentBids as $bidItem) {
            if ($bidItem->status !== BidStatusEnum::PROPOSAL_SENT) {
                continue;
            }
            $document = (new QuestionnairePackage($bidItem))
                ->getDocumentByName('doc_anketa')
                ->setAdapter(new BidDocumentAdapter($bidItem))
                ->checkLoad();

            if ($document->hasComment() || $bidItem->auto_offer) {
                $list->push($document);
            }

            $list = $list->merge((new OfferPackage($bidItem))->getSingleCollection()->checkLoad()->checkSign());
        }

        return $list;
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    public function getClientCollection(): DocumentsCollection
    {
        return new DocumentsCollection($this->agentCollection->flatten(1));
    }

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $document
     *
     * @return \App\Service\EcpSigning\Enums\HashTypeEnum
     */
    protected function getHashType(PackageDocument $document): HashTypeEnum
    {
        if ($document->cabinet === Document::CABINET_AGENT) {
            return HashTypeEnum::HASH_ECP();
        }
        /** @var OfferHash $offerHash */
        $offerHash = resolve(OfferHash::class, $this->bid->toArray());
        return $offerHash->getType();
    }

}
