<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\Bids\BidOffer;
use App\Models\Documents\BidDocument;
use App\Models\Documents\DocumentPackage;
use App\Notifications\Events\BidDocumentRequestNotification;
use App\Repository\Bid\Documents\DTO\BidDocumentDTO;
use App\Service\DocumentPackage\DocumentQuestionnairePackageService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    public function __construct(
        private readonly BidOffer $offer
    )
    {
        $this->bid = $this->offer->bid;
    }

    /**
     * @param string $bankId
     *
     * @return bool
     * @throws ClassNotFoundException
     */
    public function updateOrCreate(): bool
    {
        $this->bankName = $this->offer->bank->full_name ?? null;
        if (empty($this->bankName)) {
            return false;
        }
        if ($this->bid->offers->count() == 1) {
            return $this->update();
        }
        return true;
        // return $this->create();
    }

    /**
     * Изменить заголовки документов
     *
     * @return bool
     * @throws ClassNotFoundException
     */
    public function update(): bool
    {
        $documents = (new BidDocumentService($this->bid))->getOfferDocuments();
        $documents->each(function (BidDocumentDTO $bidDocumentDTO) {
            $packageDocument = DocumentPackage::find($bidDocumentDTO->getPid());
            BidDocumentService::updateTitle(
                BidDocument::find($bidDocumentDTO->id),
                "{$packageDocument->title} [{$this->bankName}]"
            );
        });
        return true;
    }

    /**
     * Создать индивидуальный документ
     *
     * @param string $name
     * @param array  $attr
     *
     * @return ?BidDocumentDTO
     * @throws ClassNotFoundException
     */
    public function create(string $name, array $attr = []): ?BidDocumentDTO
    {
        $documentPackage = DocumentQuestionnairePackageService::firstOrCreateIndividual(
            $name,
            $attr['title'] ?? null,
            $attr['description'] ?? null
        );

        $bidDocument = BidDocument::where([
            'document_package_id' => $documentPackage->id,
            'bid_id' => $this->bid->id,
        ])->first();
        if ($bidDocument) {
            return null;
        }

        $bidDocument = BidDocument::create([
            'document_package_id' => $documentPackage->id,
            'bid_id' => $this->bid->id,
            'title' => $attr['title'] ?? $documentPackage->title,
            'description' => $attr['description'] ?? $documentPackage->description,
            'is_required' => $documentPackage->is_required,
        ]);

        $this->bid->user->notify(
            new BidDocumentRequestNotification($this->bid, $attr['title'] ?? $documentPackage->title)
        );

        return BidDocumentService::get($bidDocument);
    }

    /**
     * Удалить индивидуальный документ
     *
     * @param BidDocument $bidDocument
     *
     * @return void
     */
    public function remove(BidDocument $bidDocument): void
    {
        FileDocumentService::removeFiles($bidDocument);
        $bidDocument->delete();
    }
}
