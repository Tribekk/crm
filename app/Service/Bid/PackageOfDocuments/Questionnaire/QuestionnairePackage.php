<?php

namespace App\Service\Bid\PackageOfDocuments\Questionnaire;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use App\Service\Bid\Anketa\Dto\DocumentDTO;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\AbstractBidPackage;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDocumentAdapter;

class QuestionnairePackage extends AbstractBidPackage
{

    /**
     * @return DocumentsCollection<Document>
     * @throws AuthException
     */
    public function getCollection(): DocumentsCollection
    {
        if ($this->bid->is_multi_bank_master_bid) {
            return $this->getMultiBankCollection();
        }

        if ($this->bid->isMultiBid()) {
            return $this->getMultiBidCollection();
        }

        return $this->getSingleCollection();
    }

    /**
     * @return DocumentsCollection<Document>
     * @throws AuthException
     */
    public function getSingleCollection(): DocumentsCollection
    {
        $rawCollection = $this->getRawCollection()->values()
            ->map(fn(Document $document) => $document->setAdapter(new BidDocumentAdapter($this->bid)));

        return new DocumentsCollection($rawCollection);
    }

    /**
     * @return DocumentsCollection<Document>
     * @throws AuthException
     */
    public function getMultiBankCollection(): DocumentsCollection
    {
        $bids = $this->bid->multiBankChildBids()
            ->when($this->bankSlugs !== null, function (Builder $query) {
                $query->whereIn('bank_slug', $this->bankSlugs);
            })
            ->get();

        $cachedCollection = $this->getRawCollection();

        return $this->getCollectionByBids($bids)->filter(function (Document $document) use ($cachedCollection) {
            return $cachedCollection->contains(fn(Document $cachedDocument) => $cachedDocument->name === $document->name);
        });
    }

    /**
     * @return DocumentsCollection<Document>
     * @throws AuthException
     */
    public function getMultiBidCollection(): DocumentsCollection
    {
        return $this->getCollectionByBids($this->bid->list);
    }

    /**
     * @param Collection $bids
     * @return DocumentsCollection<Document>
     * @throws AuthException
     */
    public function getCollectionByBids(Collection $bids): DocumentsCollection
    {
        $collection = new DocumentsCollection();

        foreach ($bids as $bidItem) {
            $package = new QuestionnairePackage($bidItem);
            $collection = $collection->merge($package->getSingleCollection());
        }

        return $collection;
    }

    /**
     * Возвращает 'сырую' коллекцию документов
     * Если заявка мультибанк, то тут будут документы со всех смежных заявок
     *
     * @return \Illuminate\Support\Collection<Document>
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    protected function getRawCollection(): Collection
    {
        $list = $this->service->getQuestionnaireDocumentList($this->bid);

        return $list
            ->filter(fn ($yorobotDocument) => $yorobotDocument->show_to_agent === true)
            ->map(function (DocumentDTO $yorobotDocument) {

                $document = new Document([]);

                $document->name = $yorobotDocument->name;
                $document->title = $yorobotDocument->title;
                $document->isRequired = $yorobotDocument->is_required;
                $document->needToSign = $yorobotDocument->need_to_sign;
                $document->needToSignBank = $yorobotDocument->need_to_sign_bank;
                $document->comment = $yorobotDocument->comment;
                $document->canBeUploaded = $yorobotDocument->can_be_uploaded;
                $document->canBeGenerated = $yorobotDocument->can_be_generated;
                $document->showToAgent = $yorobotDocument->show_to_agent ?? true;
                $document->section = $yorobotDocument->section;
                $document->hasFrontendCondition = $yorobotDocument->has_frontend_condition;
                $document->bankSlugs = [$this->bid->bank_slug];

                # Если в description есть url на шаблон
                if ($this->descriptionHasTemplateUrl($yorobotDocument->description)) {
                    $document->hasTemplate = true;
                } else {
                    $document->description = $yorobotDocument->description;
                }

                return $document;
            });
    }

    /**
     * @param string $documentName
     *
     * @return null|\App\Service\Bid\PackageOfDocuments\Document
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function getDocumentByName(string $documentName): ?Document
    {
        return $this->getSingleCollection()->getDocumentByName($documentName);
    }

    /**
     * Пример ссылки: api/internal/documents/template/2/doc_decision_major_deal_template
     *
     * @param null|string $description
     *
     * @return bool
     */
    protected function descriptionHasTemplateUrl(?string $description): bool
    {
        if ($description === null) {
            return false;
        }

        # Есть ли в description ссылка на внутренний api
        preg_match('/href="(.+)"/', $description, $match);
        $link = $match[1] ?? null;

        if ($link === null) {
            return false;
        }

        $link = Str::of($link)->after('api/');

        return $link->contains('template');
    }
}
