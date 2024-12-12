<?php

declare(strict_types=1);

namespace App\Repository\Bid\Documents;

use App\Enums\Document\DocumentPackageTypeEnum;
use App\Models\Bids\Bid;
use App\Models\Documents\BidOfferDocument;
use App\Repository\Bid\Documents\DTO\BidDocumentDTO;
use App\Service\LogicalRule\BidConditionsCalculateService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class BidOfferDocumentRepository
 */
class BidOfferDocumentRepository
{
    /** @var QueryBuilder|EloquentBuilder */
    protected QueryBuilder|EloquentBuilder $query;

    /** @var BidConditionsCalculateService */
    protected BidConditionsCalculateService $calculateService;

    /**
     * BaseAbstract constructor.
     */
    public function __construct(protected Bid $bid)
    {
        $this->calculateService = new BidConditionsCalculateService($bid);
        $this->init();
    }

    /**
     * Инициализация запроса
     *
     * @return void
     */
    private function init(): void
    {
        $this->query = BidOfferDocument::query()->with('files');
        $this->query->join('bid_offers', 'bid_offers.id', '=', 'bid_offer_documents.bid_offer_id');
        $this->query->join('bids', 'bids.id', '=', 'bid_offers.bid_id');
        $this->query->join('document_packages', 'document_packages.id', '=', 'bid_offer_documents.document_package_id');
        $this->query->select(
            [
                'bid_offer_documents.id', 'bid_offer_documents.comment', 'bid_offer_documents.created_at',
                'document_packages.id as pid', 'document_packages.is_individual',
                'document_packages.name', 'document_packages.type', 'document_packages.template',
                'document_packages.conditions_read', 'document_packages.conditions_write', 'document_packages.conditions_sign'
            ]
        );
        $this->query->addSelect(
            DB::raw('CASE WHEN bid_offer_documents.title IS NULL THEN document_packages.title ELSE bid_offer_documents.title END AS title')
        );
        $this->query->addSelect(
            DB::raw('CASE WHEN bid_offer_documents.description IS NULL THEN document_packages.description ELSE bid_offer_documents.description END AS description')
        );
        $this->query->addSelect(
            DB::raw('CASE WHEN bid_offer_documents.is_required IS NULL THEN document_packages.is_required ELSE bid_offer_documents.is_required END AS is_required')
        );
        $this->query->orderBy('created_at');
    }

    /**
     * Фильтр по типу пакета
     *
     * @param DocumentPackageTypeEnum $packageType
     *
     * @return $this
     */
    public function byType(DocumentPackageTypeEnum $packageType): static
    {
        $this->query->where('document_packages.type', $packageType);
        return $this;
    }

    /**
     * Получить документы для заявки
     *
     * @return Collection
     */
    public function getByBid(): Collection
    {
        $this->query->where('bids.id', $this->bid->id);
        $this->query->orderBy('document_packages.sort');

        $documents = collect($this->query->get());
        return $documents->map(function (BidOfferDocument $document) {
            $dto = (new Hydrator())->create(BidDocumentDTO::class, $document->toArray());
            return $dto->calculateConditions($this->calculateService);
        })->filter(fn(BidDocumentDTO $document) => $document->canRead);
    }

    /**
     * Получить документ по ИД
     *
     * @param string $documentId
     *
     * @return BidDocumentDTO|null
     * @throws ClassNotFoundException
     */
    public function get(string $documentId): ?BidDocumentDTO
    {
        $this->query->where('bid_offer_documents.id', $documentId);
        $bidDocument = $this->query->first();
        if (empty($bidDocument)) {
            return null;
        }
        $dto = (new Hydrator())->create(BidDocumentDTO::class, $bidDocument->toArray());
        return $dto->calculateConditions($this->calculateService);
    }
}
