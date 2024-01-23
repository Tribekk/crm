<?php

declare(strict_types=1);

namespace App\Repository\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Service\LogicalRule\BidConditionsCalculateService;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;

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
        $this->query->join('bids', 'bids.id', '=', 'bid_documents.bid_id');
        $this->query->join('document_packages', 'document_packages.id', '=', 'bid_documents.document_package_id');

        $this->query->select(
            [
                'bid_documents.id', 'bid_documents.comment',
                'document_packages.type',  'document_packages.name',
                'document_packages.title',  'document_packages.description',
                'document_packages.is_required',  'document_packages.description',
                'document_packages.conditions_read',  'document_packages.conditions_write',
                'document_packages.template'
            ]
        );

        $this->query->where('bids.id', $bid->id);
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
            ->filter(fn (BidDocument $document) => empty($document->conditions_read)
                || $calculateService->calculate($document->conditions_read)
            )
            ->map(function (BidDocument $document) use ($calculateService) {
                $document->can_upload = empty($document->conditions_write)
                    || $calculateService->calculate($document->conditions_write);
                $document->can_delete = $document->can_upload;
                $document->can_generate = $document->can_upload && $document->template;
                return $document;
            });
    }

    /**
     * Получить документ по ИД
     *
     * @param string $bidDocumentId
     *
     * @return array|null
     */
    public function get(string $bidDocumentId): ?Model
    {
        $this->query->join('bids', 'bids.id', '=', 'bid_documents.bid_id');
        $this->query->join('document_packages', 'document_packages.id', '=', 'bid_documents.document_package_id');

        $this->query->select(
            [
                'bid_documents.id', 'bid_documents.comment',
                'document_packages.type',  'document_packages.name',
                'document_packages.title',  'document_packages.description',
                'document_packages.is_required',  'document_packages.description',
            ]
        );

        $this->query->where('bid_documents.id', $bidDocumentId);

        return $this->query->first();
    }
}
