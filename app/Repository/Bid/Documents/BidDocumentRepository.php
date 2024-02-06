<?php

declare(strict_types=1);

namespace App\Repository\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Repository\Bid\Documents\DTO\BidDocumentDTO;
use App\Service\LogicalRule\BidConditionsCalculateService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class DocumentsRepository
 */
class BidDocumentRepository
{
    /** @var QueryBuilder|EloquentBuilder */
    protected QueryBuilder|EloquentBuilder $query;

    /**
     * BaseAbstract constructor.
     */
    public function __construct()
    {
        $this->query = BidDocument::query()->with('files');

        $this->query->join('bids', 'bids.id', '=', 'bid_documents.bid_id');
        $this->query->join('document_packages', 'document_packages.id', '=', 'bid_documents.document_package_id');

        $this->query->select(
            [
                'bid_documents.id', 'bid_documents.comment',
                'document_packages.is_individual',
                'document_packages.name', 'document_packages.type', 'document_packages.template',
                'document_packages.conditions_read', 'document_packages.conditions_write', 'document_packages.conditions_sign'
            ]
        );
        $this->query->addSelect(
            DB::raw('CASE WHEN bid_documents.title IS NULL THEN document_packages.title ELSE bid_documents.title END AS title')
        );
        $this->query->addSelect(
            DB::raw('CASE WHEN bid_documents.description IS NULL THEN document_packages.description ELSE bid_documents.description END AS description')
        );
        $this->query->addSelect(
            DB::raw('CASE WHEN bid_documents.is_required IS NULL THEN document_packages.is_required ELSE bid_documents.is_required END AS is_required')
        );
    }

    /**
     * Получить документы для заявки
     *
     * @param Bid $bid
     *
     * @return Collection
     */
    public function getByBid(Bid $bid): Collection
    {
        $this->query->where('bids.id', $bid->id);
        $this->query->orderBy('document_packages.sort');
        return $this->getAvailable($bid);
    }

    /**
     * Получить только доступные документы
     *
     * @param Bid $bid
     *
     * @return Collection
     */
    private function getAvailable(Bid $bid): Collection
    {
        $calculateService = new BidConditionsCalculateService($bid);

        $documents = collect($this->query->get());

        return $documents
            ->map(function (BidDocument $document) {
                return (new Hydrator())->create(BidDocumentDTO::class, $document->toArray());
            })
            ->filter(fn(BidDocumentDTO $document) => empty($document->getConditionsRead())
                || $calculateService->calculate($document->getConditionsRead())
            )
            ->map(function (BidDocumentDTO $document) use ($calculateService) {
                $document->canUpload = empty($document->getConditionsWrite())
                    || $calculateService->calculate($document->getConditionsWrite());
                $document->canDelete = $document->canUpload;
                $document->canGenerate = $document->canUpload && $document->template;
                return $document->toArray();
            });
    }

    /**
     * Получить документ по ИД
     *
     * @param string $bidDocumentId
     *
     * @return BidDocumentDTO|null
     * @throws ClassNotFoundException
     */
    public function get(string $bidDocumentId): ?BidDocumentDTO
    {
        $this->query->where('bid_documents.id', $bidDocumentId);
        $bidDocument = $this->query->first();
        return empty($bidDocument) ? null
            : (new Hydrator())->create(BidDocumentDTO::class, $bidDocument->toArray());
    }
}
