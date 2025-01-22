<?php

namespace App\Crm\Modules\Deal\Repository;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAccountingDocument;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Models\Document;
use App\Models\DocumentGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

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
     *
     * @return Collection
     */
    public function getDocuments(CrmDeal $deal): Collection
    {
        return Document::select([
            'documents.id as document_id', 'documents.type', 'documents.title',
            'ad.id', 'ad.path', 'ad.created_at',
            'document_generators.title as generator'
        ])
            ->where('object', CrmDealAccountingDocument::class)
            ->where(function (Builder $query) use ($deal) {
                $query->where('crm_deal_id', $deal->id)
                    ->orWhereNull('crm_deal_id');
            })
            ->leftJoin('crm_deal_accounting_documents as ad', 'ad.document_id', '=', 'documents.id')
            ->leftJoin('document_generators', 'document_generators.id', '=', 'ad.document_generator_id')
            ->get();
    }

    /**
     * @param CrmDeal     $deal
     * @param string      $documentId
     * @param string      $path
     * @param string|null $documentGeneratorId
     *
     * @return void
     */
    public function create(CrmDeal $deal, string $documentId, string $path, ?string $documentGeneratorId = null): void
    {
        CrmDealAccountingDocument::create([
            'crm_deal_id' => $deal->id,
            'document_id' => $documentId,
            'document_generator_id' => $documentGeneratorId,
            'path' => $path,
            'creator_user_id' => Auth::user()->id ?? null,
        ]);
    }
}
