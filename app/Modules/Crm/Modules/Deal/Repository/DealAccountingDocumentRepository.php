<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use App\Models\Document;
use App\Models\DocumentGenerator;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
use App\Modules\Crm\Modules\Deal\Repository\Dto\AccountingDocumentDto;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DealAccountingDocumentRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealAccountingDocument::class;
    }

    /**
     * @return Collection
     */
    public function getGenerators(): Collection
    {
        return DocumentGenerator::select([
            'document_generators.*'
        ])
        ->join('documents', 'documents.id', '=', 'document_generators.document_id')
        ->where('documents.object', CrmDealAccountingDocument::class)
        ->get();
    }

    /**
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return CrmDealAccountingDocument|null
     */
    public function getDocumentByGenerator(CrmDeal $deal, DocumentGenerator $generator): CrmDealAccountingDocument|null
    {
        return CrmDealAccountingDocument::where('crm_deal_id', $deal->id)
            ->where('document_generator_id', $generator->id)
            ->first();
    }

    /**
     * @param CrmDeal $deal
     * @param string  $documentId
     *
     * @return CrmDealAccountingDocument|null
     */
    public function getDocumentByDocumentId(CrmDeal $deal, string $documentId): CrmDealAccountingDocument|null
    {
        return CrmDealAccountingDocument::where('crm_deal_id', $deal->id)
            ->where('document_id', $documentId)
            ->first();
    }

    /**
     * @return Collection
     */
    public function getDocuments(CrmDeal $deal): Collection
    {
        $query = Document::where('object', CrmDealAccountingDocument::class);
        if ($deal->is_framework_agreement) {
            $query->where(function ($query) {
                $query->whereNull('rule_framework_agreement');
                $query->orWhere('rule_framework_agreement', false);
            });
        }
        $query->orderBy('priority');
        return $query->get();
    }

    /**
     * @param AccountingDocumentDto $dto
     *
     * @return CrmDealAccountingDocument
     */
    public function create(AccountingDocumentDto $dto): CrmDealAccountingDocument
    {
        $document = new CrmDealAccountingDocument();
        $document->crm_deal_id = $dto->dealId;
        $document->document_id = $dto->documentId;
        $document->document_generator_id = $dto->documentGeneratorId;
        $document->path = $dto->path;
        $document->creator_user_id = Auth::user()->id ?? null;
        $document->number = $dto->number ?? $this->getNumber($document);
        $document->date = Carbon::now();
        $document->title = $this->getTitle($document);
        $document->save();
        return $document;
    }

    /**
     * @param CrmDealAccountingDocument $document
     * @param string                    $path
     *
     * @return CrmDealAccountingDocument
     */
    public function update(CrmDealAccountingDocument $document, string $path): CrmDealAccountingDocument
    {
        $document->path = $path;
        // $document->date = Carbon::now();
        $document->creator_user_id = Auth::user()->id ?? null;
        $document->title = $this->getTitle($document);
        $document->save();
        return $document;
    }

    /**
     * @param CrmDealAccountingDocument $accountingDocument
     *
     * @return int
     */
    private function getNumber(CrmDealAccountingDocument $accountingDocument): int
    {
        /** @var CrmDealAccountingDocument $rows */
        $rows = CrmDealAccountingDocument::where('crm_deal_id', $accountingDocument->crm_deal_id)
            ->where('document_id', $accountingDocument->document_id)
            ->whereNotNull('number')
            ->first();
        if ($rows) {
            return $rows->number;
        }
        $request = DB::select("SELECT max(number) as number
            FROM crm_deal_accounting_documents
            JOIN crm_deals ON crm_deals.id = crm_deal_accounting_documents.crm_deal_id
            WHERE document_id = ?
              AND organization_id = (SELECT organization_id FROM crm_deals WHERE id = ?)
              AND number IS NOT NULL", [$accountingDocument->document_id, $accountingDocument->crm_deal_id]);
        $number = $request[0]->number ?? null;
        return $number ? ($number + 1) : 1;
    }

    /**
     * Заголовок документа
     *
     * @param CrmDealAccountingDocument $accountingDocument
     *
     * @return string
     */
    private function getTitle(CrmDealAccountingDocument $accountingDocument): string
    {
        return "{$accountingDocument->document->title} №{$accountingDocument->number} от "
            . $accountingDocument->date->format('d.m.Y');
    }

    /**
     * @param CrmDeal           $deal
     * @param DocumentGenerator $documentGenerator
     *
     * @return void
     */
    public function deleteByDealAndGenerator(CrmDeal $deal, DocumentGenerator $documentGenerator): void
    {
        CrmDealAccountingDocument::where('crm_deal_id', $deal->id)
            ->where('document_generator_id', $documentGenerator->id)
            ->delete();
    }
}
