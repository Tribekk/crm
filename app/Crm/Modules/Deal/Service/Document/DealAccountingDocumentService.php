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
        return collect($this->repository->getDocuments())->map(function (Document $document) use ($deal) {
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
