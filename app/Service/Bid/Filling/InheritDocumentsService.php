<?php

declare(strict_types=1);

namespace App\Service\Bid\Filling;

use App\Enums\Document\DocumentPackageTypeEnum;
use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Models\Documents\DocumentFile;
use App\Repository\Bid\Documents\BidDocumentRepository;
use App\Repository\Bid\Documents\DTO\BidDocumentDTO;
use App\Repository\Bid\Documents\DTO\BidFileDTO;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class InheritDocumentsService
{
    /**
     * InheritDocumentsService constructor.
     *
     * @param Bid $bid
     * @param Bid $sourceBid
     */
    public function __construct(
        /** @var Bid $bid Текущая заявка (обновляемая) */
        protected Bid $bid,
        /** @var Bid $sourceBid Заявка-донор */
        protected Bid $sourceBid
    )
    {
    }

    /**
     * Запустить процесс наследования документов
     *
     * @param DocumentPackageTypeEnum $packageType
     *
     * @return void
     */
    public function inherit(DocumentPackageTypeEnum $packageType): void
    {
        $bidDocuments = (new BidDocumentRepository($this->sourceBid))
            ->byType($packageType)
            ->getByBid();

        /** @var BidDocumentDTO $dto */
        foreach ($bidDocuments as $bidDocumentDTO) {
            $this->createBidDocument($bidDocumentDTO);
        }
    }

    /**
     * @param BidDocumentDTO $sourceBidDocumentDTO
     *
     * @return void
     */
    private function createBidDocument(BidDocumentDTO $sourceBidDocumentDTO): void
    {
        $bidDocument = BidDocument::updateOrCreate([
            'document_package_id' => $sourceBidDocumentDTO->getPid(),
            'bid_id' => $this->bid->id,
        ], [
            'document_package_id' => $sourceBidDocumentDTO->getPid(),
            'bid_id' => $this->bid->id,
            'title' => $sourceBidDocumentDTO->title,
            'description' => $sourceBidDocumentDTO->description,
            'is_required' => $sourceBidDocumentDTO->isRequired,
        ]);
        $this->createBidDocumentFiles($sourceBidDocumentDTO, $bidDocument);
    }

    /**
     * Создаем файлы
     *
     * @param BidDocumentDTO $sourceBidDocumentDTO
     * @param BidDocument $bidDocument
     *
     * @return void
     */
    private function createBidDocumentFiles(BidDocumentDTO $sourceBidDocumentDTO, BidDocument $bidDocument): void
    {
        if (!$sourceBidDocumentDTO->uploaded) {
            return;
        }
        /** @var BidFileDTO $bidFileDTO */
        foreach ($sourceBidDocumentDTO->files as $bidFileDTO) {
            $path = "bids/{$this->bid->id}/documents/{$bidFileDTO->name}";
            Storage::disk('local')->copy($bidFileDTO->getPath(), $path);
            DocumentFile::create([
                'fileable_type' => BidDocument::class,
                'fileable_id' => $bidDocument->id,
                'hash' => md5(Storage::disk('local')->get($path)),
                'path' => $path,
                'name' => File::basename(Storage::disk('local')->path($path)),
                'title' => $bidFileDTO->title,
            ]);
        }
    }
}
