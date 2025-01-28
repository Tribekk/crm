<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAccountingDocument;
use App\Crm\Modules\Deal\Http\Requests\DealAccountingDocument\UploadRequest;
use App\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;
use App\Crm\Modules\Deal\Repository\Dto\AccountingDocumentDto;
use App\Models\Document;
use App\Models\DocumentGenerator;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\DocumentGenerator\AbstractGenerator;
use Modules\DocumentGenerator\CrmDeal\CrmDealDocxGenerator;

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
                            'number' => $item->number,
                            'date' => $item->date,
                            'generator' => $item->generator,
                            'title' => $item->title,
                            'filename' => File::basename(Storage::path($item->path)),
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
        if (!$this->needGenerate($deal, $documentGenerator)) {
            return;
        }
        try {
            /** @var AbstractGenerator $generator */
            $generator = new ($documentGenerator->generator)($documentGenerator, $deal);

            $document = $this->repository->getDocumentByGenerator($deal, $documentGenerator);
            if (!$document) {
                // Создаем элемент в БД, для генерации номера документа
                $dto = new AccountingDocumentDto($deal->id, $documentGenerator->document_id);
                $dto->documentGeneratorId = $documentGenerator->id;
                $document = $this->repository->create($dto);
            } else {
                Storage::disk('local')->delete($document->path);
            }

            // Генерируем документ
            $directory = $this->getDocumentLocation($deal);
            $generator->generate()->save($directory);

            // Сохраняем путь к файлу
            $document->path = $generator->getPath();
            $document->date = Carbon::now();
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
     * @param CrmDeal  $deal
     * @param Document $document
     *
     * @return void
     */
    public function generateByDocument(CrmDeal $deal, Document $document): void
    {
        /** @var DocumentGenerator $documentGenerator */
        foreach ($document->generators as $documentGenerator) {
            $this->generate($deal, $documentGenerator);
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

    /**
     * @param CrmDeal           $deal
     * @param DocumentGenerator $documentGenerator
     *
     * @return bool
     */
    private function needGenerate(CrmDeal $deal, DocumentGenerator $documentGenerator): bool
    {
        if (empty($documentGenerator->rule_legal_form)) {
            return true;
        }
        if ($documentGenerator->rule_legal_form === 'ИП' && $deal->company->entity->isIp()) {
            return true;
        }
        if ($documentGenerator->rule_legal_form === 'ЮЛ' && $deal->company->entity->isUL()) {
            return true;
        }
        return false;
    }
}
