<?php

namespace App\Service\Bid\PackageOfDocuments\Questionnaire;

use App\Enums\Documents\DocumentTypeEnum;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use App\Service\Bid\Anketa\Dto\DocumentDTO;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\AbstractBidPackage;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDocumentAdapter;
use Kreait\Firebase\Exception\AuthException;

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
     * @return Collection<Document>
     */
    protected function getRawCollection(): Collection
    {
        $list = $this->service->getQuestionnaireDocumentList($this->bid);

        return $list
            ->filter(fn ($documentDTO) => $documentDTO->show_to_agent === true)
            ->map(function (DocumentDTO $documentDTO) {

                $document = new Document([]);

                $document->name = $documentDTO->name;
                $document->title = $documentDTO->title;
                $document->isRequired = $documentDTO->is_required;
                $document->needToSign = $documentDTO->need_to_sign;
                $document->needToSignBank = $documentDTO->need_to_sign_bank;
                $document->comment = $documentDTO->comment;
                $document->canBeUploaded = $documentDTO->can_be_uploaded;
                $document->canBeGenerated = $documentDTO->can_be_generated;
                $document->showToAgent = $documentDTO->show_to_agent ?? true;
                $document->section = $documentDTO->section;
                $document->hasFrontendCondition = $documentDTO->has_frontend_condition;
                $document->bankSlugs = [$this->bid->bank_slug];
                $document->type = DocumentTypeEnum::QUESTIONNAIRE();
                return $document;
            });
    }

    /**
     * @param string $documentName
     *
     * @return null|Document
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
