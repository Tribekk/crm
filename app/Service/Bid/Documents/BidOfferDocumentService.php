<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Enums\Documents\DocumentTypeEnum;
use App\Models\Bids\Bid;
use App\Models\Bids\BidOffer;
use App\Models\Documents\BidOfferDocument;
use App\Models\Documents\DocumentPackage;
use App\Repository\Bid\Documents\DocumentPackageRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class BidOfferDocumentService
 *
 * @package App\Service\Bid\Documents
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidOfferDocumentService
{
    private readonly Bid $bid;

    private readonly ?string $bankName;
    private DocumentPackageRepository $repository;

    public function __construct(
        private readonly BidOffer $offer
    )
    {
        $this->bid = $this->offer->bid;
        $this->bankName = $this->offer->bank->full_name ?? null;
        $this->repository = new DocumentPackageRepository();
    }

    /**
     * Создать документы предложения
     *
     * @return void
     */
    public function create(): void
    {
        $documents = $this->repository->getByTypes($this->bid, [DocumentTypeEnum::OFFER()->getValue()]);
        /** @var DocumentPackage $document */
        foreach ($documents as $document) {
            BidOfferDocument::updateOrCreate([
                'document_package_id' => $document->id,
                'bid_offer_id' => $this->offer->id,
            ], [
                'document_package_id' => $document->id,
                'bid_offer_id' => $this->offer->id,
                'title' => $this->bankName ? "{$document->title} [{$this->bankName}]" :$document->title,
                'description' => $document->description,
                'is_required' => $document->is_required,
            ]);
        }
    }

    /**
     * Изменить документ предложения
     *
     * @return void
     */
    public function update(): void
    {
        $this->offer->documents->each(function (BidOfferDocument $bidOfferDocument) {
            $bidOfferDocument->title = $this->bankName
                ? "{$bidOfferDocument->documentPackage->title} [{$this->bankName}]"
                : $bidOfferDocument->documentPackage->title;
            $bidOfferDocument->save();
        });
    }

    /**
     * Удалить документы для предложения
     *
     * @return void
     */
    public function remove(): void
    {
        DB::delete('DELETE FROM bid_offer_documents WHERE bid_offer_id = ?', [$this->offer->id]);
    }
}
