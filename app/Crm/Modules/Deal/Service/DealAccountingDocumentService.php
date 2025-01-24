<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAccountingDocument;
use App\Crm\Modules\Deal\Http\Requests\DealAccountingDocument\UploadRequest;
use App\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;
use App\Crm\Modules\Deal\Repository\Dto\AccountingDocumentDto;
use App\Models\DocumentGenerator;
use App\Service\Document\DocumentNumberService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\DocumentGenerator\CrmDeal\CrmDealInvoiceDocxGenerator;

readonly class DealAccountingDocumentService
{
    public function __construct(private DealAccountingDocumentRepository $repository)
    {

    }

    /**
     * @param CrmDeal $deal
     *
     * @return Collection
     */
    public function allByDeal(CrmDeal $deal): Collection
    {
        $this->generateAllByDeal($deal);
        $documents = collect($this->repository->getDocuments($deal));
        return $documents->groupBy('document_id')->map(function ($items, $id) {
            return [
                'document_id' => $id,
                'title' => $items[0]->title,
                'type' => $items[0]->type,
                'documents' => collect($items)
                    ->filter(fn($item) => !empty($item->path))
                    ->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'created_at' => $item->created_at,
                            'generator' => $item->generator,
                            'title' => $item->title,
                            'filename' => $item->generator
                                ? $item->title . '.' . File::extension(Storage::path($item->path))
                                : File::basename(Storage::path($item->path)),
                            'type' => $item->type,
                        ];
                    })
            ];
        });
    }

    /**
     * @param CrmDeal       $deal
     * @param UploadRequest $request
     *
     * @return void
     */
    public function upload(CrmDeal $deal, UploadRequest $request): void
    {
        $path = $this->getDocumentLocation($deal, $request->file->getClientOriginalName());
        if (!Storage::disk('local')->put($path, $request->file->getContent()
        )) {
            return;
        }
        $dto = new AccountingDocumentDto($deal->id, $request->documentId, $path);
        $this->repository->create($dto);
    }

    /**
     * @param CrmDeal                $deal
     * @param DocumentGenerator|null $documentGenerator
     *
     * @return void
     */
    public function generate(CrmDeal $deal, DocumentGenerator|null $documentGenerator = null): void
    {
        if (empty($documentGenerator)) {
            return;
        }
        if ($document = $this->repository->getDocumentByGenerator($deal, $documentGenerator)) {
            $number = $document->number;
            $this->delete($document);
        }
        try {
            // Создаем элемент в БД, для генерации номера документа
            $dto = new AccountingDocumentDto($deal->id, $documentGenerator->document_id);
            $dto->documentGeneratorId = $documentGenerator->id;
            $dto->number = $number ?? null;
            $document = $this->repository->create($dto);

            // Генерируем документ
            /** @var CrmDealInvoiceDocxGenerator $generator */
            $generator = new ($documentGenerator->generator)($documentGenerator, $deal);
            $dt = Carbon::now()->format('Y-m-d H-i-s');
            $path = $this->getDocumentLocation(
                $deal,
                "{$documentGenerator->document->title} {$dt}.{$documentGenerator->extension}"
            );
            $generator->generate()->save($path);

            // Сохраняем путь к файлу
            $document->path = $path;
            $document->save();
        } catch (\Throwable $throwable) {
            Log::error("При генерации документа произошла ошибка: " . $throwable->getMessage() . PHP_EOL, [
                'deal' => $deal->id,
                'documentGenerator' => $documentGenerator,
                'throwable' => $throwable,
            ]);
        }
    }

    /**
     * @param CrmDealAccountingDocument $document
     *
     * @return void
     */
    public function delete(CrmDealAccountingDocument $document): void
    {
        Storage::disk('local')->delete($document->path);
        $document->delete();
    }

    /**
     * Генерация всех документов
     *
     * @param CrmDeal $deal
     * @param bool    $forcibly
     *
     * @return void
     */
    public function generateAllByDeal(CrmDeal $deal, bool $forcibly = false): void
    {
        $documentGenerators = $this->repository->getGenerators();
        /** @var DocumentGenerator $documentGenerator */
        foreach ($documentGenerators as $documentGenerator) {
            if (!$forcibly && $this->repository->getDocumentByGenerator($deal, $documentGenerator)) {
                continue;
            }
            $this->generate($deal, $documentGenerator);
        }
    }

    /**
     * @param CrmDeal     $deal
     * @param string|null $filename
     *
     * @return string
     */
    private function getDocumentLocation(CrmDeal $deal, ?string $filename = null): string
    {
        return $filename
            ? "deals/{$deal->id}/accounting-documents/{$filename}"
            : "deals/{$deal->id}/accounting-documents";
    }
}
