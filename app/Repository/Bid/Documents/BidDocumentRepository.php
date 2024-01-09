<?php

declare(strict_types=1);

namespace App\Repository\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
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
    }

    /**
     * Получить документы для заявки
     *
     * @param string $bidId
     *
     * @return Collection
     */
    public function getByBid(string $bidId): Collection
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

        $this->query->where('bids.id', $bidId);
        return collect($this->query->get());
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
