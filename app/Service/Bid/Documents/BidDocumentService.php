<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Repository\Bid\Documents\DocumentPackageRepository;

class BidDocumentService
{
    private DocumentPackageRepository $repository;

    public function __construct(
        private Bid $bid
    )
    {
        $this->repository = new DocumentPackageRepository();
    }

    /**
     * Создать документы для заявки
     *
     * @return void
     */
    public function createDocuments(): void
    {
        $documents = $this->repository->get($this->bid);
        foreach ($documents as $document) {
            BidDocument::create([
                'document_package_id' => $document->id,
                'bid_id' => $this->bid->id,
            ]);
        }
    }
}
