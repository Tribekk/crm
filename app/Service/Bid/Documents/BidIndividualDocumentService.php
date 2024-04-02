<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Notifications\Events\BidDocumentRequestNotification;
use App\Repository\Bid\Documents\DTO\BidDocumentDTO;
use App\Service\DocumentPackage\DocumentQuestionnairePackageService;
use ClassTransformer\Exceptions\ClassNotFoundException;

/**
 * Class BidIndividualDocumentService
 *
 * @package App\Service\Bid\Documents
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidIndividualDocumentService
{
    public function __construct(
        private Bid $bid
    )
    {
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
     * Изменить индивидуальный документ
     *
     * @param BidDocument $bidDocument
     * @param array       $attr
     *
     * @return ?BidDocumentDTO
     * @throws ClassNotFoundException
     */
    public function update(BidDocument $bidDocument, array $attr = []): ?BidDocumentDTO
    {
        $bidDocument->title = $attr['title'] ?? $bidDocument->title;
        $bidDocument->description = $attr['description'] ?? $bidDocument->description;
        $bidDocument->save();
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
