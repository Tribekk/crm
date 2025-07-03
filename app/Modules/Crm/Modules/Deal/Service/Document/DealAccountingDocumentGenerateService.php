<?php

namespace App\Modules\Crm\Modules\Deal\Service\Document;

use App\Enums\Document\DocumentGeneratorMethodEnum;
use App\Models\Document;
use App\Models\DocumentGenerator;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;
use App\Modules\Crm\Modules\Deal\Repository\Dto\AccountingDocumentDto;
use App\Repository\Document\DocumentRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\DocumentGenerator\AbstractGenerator;
use Throwable;

readonly class DealAccountingDocumentGenerateService
{
    public function __construct(
        private DocumentRepository $documentRepository,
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
            if (
                !empty($documentGenerator)
                && !$this->ruleService->checkRule($deal, $documentGenerator)
            ) {
                $this->generate($deal, $documentGenerator);
            }
        }
        $this->generateAllByDeal($deal);
    }

    /**
     * Принудительная генерация всех документов для сделки
     *
     * @param CrmDeal $deal
     *
     * @return void
     */
    public function deleteIrrelevantByDeal(CrmDeal $deal): void
    {
        $accountingDocuments = $deal->accountingDocuments;
        /** @var CrmDealAccountingDocument $accountingDocument */
        foreach ($accountingDocuments as $accountingDocument) {
            $documentGenerator = $accountingDocument->documentGenerator;
            if (
                !empty($documentGenerator)
                && !$this->ruleService->checkRule($deal, $documentGenerator)
            ) {
                Storage::disk('local')->delete($accountingDocument->path);
                $accountingDocument->delete();
            }
        }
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
        $this->deleteIrrelevantByDeal($deal);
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
        /** @var DocumentGenerator $documentGenerator */
        foreach ($document->generators as $documentGenerator) {
            if (!$this->ruleService->checkRule($deal, $documentGenerator)) {
                $this->repository->deleteByDealAndGenerator($deal, $documentGenerator);
                continue;
            }
            $this->generate($deal, $documentGenerator);
        }
        $this->deleteIrrelevantByDeal($deal);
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

            // Сохраняем
            $this->repository->update($document, $generator->getPath());

            // После генерации - генерация связанных документов
            $this->afterGenerated($deal, $documentGenerator);
        } catch (Throwable $throwable) {
            Log::error("При генерации документа произошла ошибка: " . $throwable->getMessage() . PHP_EOL, [
                'deal' => $deal->id,
                'documentGenerator' => $documentGenerator,
                'throwable' => $throwable,
            ]);
        }
    }

    /**
     * @param CrmDeal                $deal
     * @param DocumentGenerator|null $documentGenerator
     *
     * @return void
     */
    public function afterGenerated(CrmDeal $deal, DocumentGenerator|null $documentGenerator = null): void
    {
        $documents = $this->documentRepository->getDocumentByMethodAndAfterDocumentId($documentGenerator->document_id);
        /** @var Document $document */
        foreach ($documents as $document) {
            $this->generateAllByDocumentAndDeal($deal, $document);
        }
    }
}
