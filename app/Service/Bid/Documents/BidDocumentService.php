<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Enums\Document\DocumentPackageTypeEnum;
use App\Enums\Documents\DocumentTypeEnum;
use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Models\Documents\BidOfferDocument;
use App\Models\Documents\DocumentFile;
use App\Models\Documents\DocumentPackage;
use App\Repository\Bid\Documents\BidDocumentRepository;
use App\Repository\Bid\Documents\BidOfferDocumentRepository;
use App\Repository\Bid\Documents\DocumentPackageRepository;
use App\Repository\Bid\Documents\DTO\BidDocumentDTO;
use App\Service\Bid\Documents\Generator\DocumentGeneratorService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\FileBag;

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
     * Загрузить файлы для документа
     *
     * @param BidDocument|BidOfferDocument $bidDocument
     * @param FileBag                      $files
     *
     * @return ?BidDocumentDTO
     * @throws ClassNotFoundException
     */
    public static function uploadFiles(BidDocument|BidOfferDocument $bidDocument, FileBag $files): ?BidDocumentDTO
    {
        FileDocumentService::removeFiles($bidDocument);
        /** @var UploadedFile $file */
        foreach ($files->get('files') as $i => $file) {
            FileDocumentService::saveFile($bidDocument, $file, $i);
        }
        return self::get($bidDocument);
    }

    /**
     * @param BidDocument|BidOfferDocument $bidDocument
     *
     * @return BidDocumentDTO|null
     * @throws ClassNotFoundException
     */
    public static function get(BidDocument|BidOfferDocument $bidDocument): ?BidDocumentDTO
    {
        if (is_a($bidDocument, BidOfferDocument::class)) {
            return (new BidOfferDocumentRepository($bidDocument->bid))->get($bidDocument->id);
        }
        return (new BidDocumentRepository($bidDocument->bid))->get($bidDocument->id);
    }

    /**
     * Генерировать документ
     *
     * @param BidDocument|BidOfferDocument $bidDocument
     *
     * @return ?BidDocumentDTO
     * @throws ClassNotFoundException
     */
    public static function generate(BidDocument|BidOfferDocument $bidDocument): ?BidDocumentDTO
    {
        $service = new DocumentGeneratorService($bidDocument);
        $service->generate()->save();
        return self::get($bidDocument);
    }

    /**
     * Расположение файла документа
     *
     * @param BidDocument|BidOfferDocument $bidDocument
     *
     * @return DocumentFile|null
     */
    public static function getDocumentFile(BidDocument|BidOfferDocument $bidDocument): ?DocumentFile
    {
        $files = $bidDocument->files;
        return $files->isEmpty() ? null : $files->first();
    }

    /**
     * Удалить файлы документа
     *
     * @param BidDocument|BidOfferDocument $bidDocument
     *
     * @return ?BidDocumentDTO
     * @throws ClassNotFoundException
     */
    public static function remove(BidDocument|BidOfferDocument $bidDocument): ?BidDocumentDTO
    {
        FileDocumentService::removeFiles($bidDocument);
        return self::get($bidDocument);
    }

    /**
     * Создать документы для заявки
     *
     * @return void
     */
    public function createDocuments(): void
    {
        $documents = $this->repository->getByTypes($this->bid, [
            DocumentTypeEnum::ISSUE()->getValue(),
            DocumentTypeEnum::QUESTIONNAIRE()->getValue()
        ]);
        /** @var DocumentPackage $document */
        foreach ($documents as $document) {
            BidDocument::updateOrCreate([
                'document_package_id' => $document->id,
                'bid_id' => $this->bid->id,
            ], [
                'document_package_id' => $document->id,
                'bid_id' => $this->bid->id,
                'title' => $document->title,
                'description' => $document->description,
                'is_required' => $document->is_required,
            ]);
        }
    }

    /**
     * Получить список документов для заявки
     *
     * @return Collection
     */
    public function getDocuments(): Collection
    {
        $bidDocuments = (new BidDocumentRepository($this->bid))
            ->getByBid()
            ->groupBy('type');
        $bidOfferDocuments = (new BidOfferDocumentRepository($this->bid))
            ->getByBid()
            ->groupBy('type');
        return $bidDocuments->merge($bidOfferDocuments);
    }

    /**
     * Получить список документов для заявки
     *
     * @return Collection
     */
    public function getOfferDocuments(): Collection
    {
        return (new BidDocumentRepository($this->bid))
            ->byType(DocumentPackageTypeEnum::OFFER)
            ->getByBid();
    }

    /**
     * @param string $name
     *
     * @return BidDocument|null
     */
    public function getByName(string $name): ?BidDocument
    {
        $documents = (new BidDocumentRepository($this->bid))->getByBid();
        $bidDocumentDTO = $documents->first(fn(BidDocumentDTO $documentDTO) => $documentDTO->name === $name);
        if (!$bidDocumentDTO) {
            return null;
        }
        return BidDocument::find($bidDocumentDTO->id);
    }
}
