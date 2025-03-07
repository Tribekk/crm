<?php

namespace App\Modules\Crm\Modules\Deal\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Modules\Deal\Http\Requests\DealAccountingDocument\UploadRequest;
use App\Modules\Crm\Modules\Deal\Http\Resources\Document\DocumentResource;
use App\Modules\Crm\Modules\Deal\Service\Document\DealAccountingDocumentGenerateService;
use App\Modules\Crm\Modules\Deal\Service\Document\DealAccountingDocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DealAccountingDocumentController extends Controller
{
    public function __construct(
        private readonly DealAccountingDocumentService $service,
        private readonly DealAccountingDocumentGenerateService $generateService
    )
    {

    }

    /**
     * @param CrmDeal $deal
     *
     * @return JsonResponse
     */
    public function index(CrmDeal $deal): JsonResponse
    {
        return ApiResponse::success(DocumentResource::collection($this->service->allByDeal($deal)));
    }

    public function upload(CrmDeal $deal, UploadRequest $request): JsonResponse
    {
        $this->service->upload($deal, $request);
        return ApiResponse::success();
    }

    public function generate(CrmDeal $deal, CrmDealAccountingDocument $document): JsonResponse
    {
        $this->generateService->generate($deal, $document->documentGenerator);
        return ApiResponse::success();
    }

    public function generateByDocument(CrmDeal $deal, Document $document): JsonResponse
    {
        $this->generateService->generateAllByDocumentAndDeal($deal, $document);
        return ApiResponse::success();
    }

    /**
     * @param CrmDeal                   $deal
     * @param CrmDealAccountingDocument $document
     *
     * @return BinaryFileResponse
     */
    public function download(CrmDeal $deal, CrmDealAccountingDocument $document): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($document->path));
    }

    /**
     * @param CrmDeal                   $deal
     * @param CrmDealAccountingDocument $document
     *
     * @return JsonResponse
     */
    public function delete(CrmDeal $deal, CrmDealAccountingDocument $document): JsonResponse
    {
        $this->service->delete($document);
        return ApiResponse::success();
    }
}
