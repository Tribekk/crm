<?php

namespace App\Crm\Modules\Deal\Service\Document;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAccountingDocument;
use App\Crm\Modules\Deal\Http\Requests\DealAccountingDocument\UploadRequest;
use App\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;
use App\Crm\Modules\Deal\Repository\Dto\AccountingDocumentDto;
use App\Enums\Document\DocumentGeneratorMethodEnum;
use App\Enums\OPFEnum;
use App\Models\Document;
use App\Models\DocumentGenerator;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\DocumentGenerator\AbstractGenerator;
use Throwable;

readonly class DealAccountingDocumentGenerateService
{
    public function __construct(
        private DealAccountingDocumentRepository $repository,
        private DealAccountingDocumentGenerateRuleService $ruleService
    )
    {

    }

    /**
     * Принудительная генерация всех документов для сделки
     *
     * @param CrmDeal $deal
     *
     * @return void
     */
    public function generateAllByDealForcibly(CrmDeal $deal): void
    {
        $accountingDocuments = $deal->accountingDocuments;
        /** @var CrmDealAccountingDocument $accountingDocument */
        foreach ($accountingDocuments as $accountingDocument) {
            $documentGenerator = $accountingDocument->documentGenerator;
            if (empty($documentGenerator)) {
                continue;
            }
            if (!$this->ruleService->checkRule($deal, $documentGenerator)) {
                Storage::disk('local')->delete($accountingDocument->path);
                $accountingDocument->delete();
                continue;
            }
            $this->generate($deal, $documentGenerator);
        }
        $this->generateAllByDeal($deal);
    }

    /**
     * Генерация всех документов для сделки
     *
     * @param CrmDeal $deal
     *
     * @return void
     */
    public function generateAllByDeal(CrmDeal $deal): void
    {
        $documentGenerators = $this->repository->getGenerators();
        /** @var DocumentGenerator $documentGenerator */
        foreach ($documentGenerators as $documentGenerator) {
            if (!$this->ruleService->isAutoGenerate($deal, $documentGenerator)) {
                continue;
            }
            if (!$this->ruleService->checkRule($deal, $documentGenerator)) {
                continue;
            }
            $this->generate($deal, $documentGenerator);
        }
    }

    /**
     * Генерация всех документов для сделки для определенного документа
     *
     * @param CrmDeal  $deal
     * @param Document $document
     *
     * @return void
     */
    public function generateAllByDocumentAndDeal(CrmDeal $deal, Document $document): void
    {
        $this->repository->deleteByDealAndDocument($deal, $document);
        /** @var DocumentGenerator $documentGenerator */
        foreach ($document->generators as $documentGenerator) {
            if (!$this->ruleService->checkRule($deal, $documentGenerator)) {
                continue;
            }
            $this->generate($deal, $documentGenerator);
        }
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
        try {
            /** @var AbstractGenerator $generator */
            Log::info('ГЕНЕРАТОР нашли ' . $documentGenerator->title);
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
            $directory = DealAccountingDocumentHelper::getDocumentLocation($deal);
            $generator->generate()->save($directory);

            // Сохраняем путь к файлу
            $document->path = $generator->getPath();
            $document->date = Carbon::now();
            $document->save();
        } catch (Throwable $throwable) {
            Log::error("При генерации документа произошла ошибка: " . $throwable->getMessage() . PHP_EOL, [
                'deal' => $deal->id,
                'documentGenerator' => $documentGenerator,
                'throwable' => $throwable,
            ]);
        }
    }

    /**
     * Можно ли автоматически генерировать документ
     *
     * @param DocumentGenerator $documentGenerator
     * @param CrmDeal           $deal
     *
     * @return bool
     */
    private function isAutoGenerate(DocumentGenerator $documentGenerator, CrmDeal $deal): bool
    {
        if ($documentGenerator->method === DocumentGeneratorMethodEnum::MANUALLY) {
            return false;
        }
        if ($this->repository->getDocumentByGenerator($deal, $documentGenerator)) {
            return false;
        }
        return true;
    }
}
