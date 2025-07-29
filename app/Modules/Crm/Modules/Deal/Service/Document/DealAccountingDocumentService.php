<?php

namespace App\Modules\Crm\Modules\Deal\Service\Document;

use App\Models\Document;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Modules\Deal\Http\Requests\DealAccountingDocument\UploadRequest;
use App\Modules\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;
use App\Modules\Crm\Modules\Deal\Repository\Dto\AccountingDocumentDto;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

readonly class DealAccountingDocumentService
{
    public function __construct(
        private DealAccountingDocumentRepository $repository,
        private DealAccountingDocumentGenerateService $generateService
    )
    {

    }

    /**
     * @param CrmDeal $deal
     *
     * @return Collection
     */
    public function allByDeal(CrmDeal $deal): Collection
    {
        $this->generateService->generateAllByDeal($deal);
        return collect($this->repository->getDocuments($deal))->map(function (Document $document) use ($deal) {
            $document->items = $document->items($deal->id, 'crm_deal_id');
            return $document;
        });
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
     * @param CrmDeal       $deal
     * @param UploadRequest $request
     *
     * @return void
     */
    public function upload(CrmDeal $deal, UploadRequest $request): void
    {
        $path = DealAccountingDocumentHelper::getDocumentLocation($deal, $request->file->getClientOriginalName());
        if (!Storage::disk('local')->put($path, $request->file->getContent())) {
            return;
        }
        $dto = new AccountingDocumentDto($deal->id, $request->documentId, $path);
        $this->repository->create($dto);
    }
}
