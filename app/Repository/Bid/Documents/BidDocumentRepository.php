<?php

declare(strict_types=1);

namespace App\Repository\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class DocumentsRepository
 */
class BidDocumentRepository
{
    /** @var User */
    protected User $user;

    /** @var QueryBuilder|EloquentBuilder */
    protected QueryBuilder|EloquentBuilder $query;

    /**
     * BaseAbstract constructor.
     */
    public function __construct(protected Bid $bid, User $user)
    {
        $this->user = $user;
        $this->query = BidDocument::query();
    }

    /**
     * Получить документы
     *
     * @return Collection
     */
    public function get(): Collection
    {
        $this->query->join('bids', 'bids.id', '=', 'bid_documents.bid_id');
        $this->query->join('document_packages', 'document_packages.id', '=', 'bid_documents.document_package_id');
        $this->query->leftJoin('document_files', 'document_files.fileable_id', '=', 'bid_documents.id');

        $this->query->select(
            [
                'bid_documents.id', 'bid_documents.comment',
                'document_packages.type',  'document_packages.name',
                'document_packages.title',  'document_packages.description',
                'document_packages.is_required',  'document_packages.description',
                'document_files.path',
            ]
        );

        $this->query->where('bids.id', $this->bid->id);

        return collect($this->query->get());
    }
}
