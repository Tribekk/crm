<?php

namespace App\Http\Controllers\Api\Bids\Documents;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Documents\UploadDocumentRequest;
use App\Http\Resources\Document\DownloadDocumentFileResource;
use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Service\Bid\Documents\BidDocumentService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function index(Bid $bid): JsonResponse
    {
        $service = new BidDocumentService($bid);
        return ApiResponse::success($service->getDocuments());
    }

    /**
     * Загрузить документ
     *
     * @param BidDocument           $document
     * @param UploadDocumentRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function upload(BidDocument $document, UploadDocumentRequest $request): JsonResponse
    {
        return ApiResponse::success(BidDocumentService::uploadFiles($document, $request->files));
    }

    /**
     * Генерировать документ
     *
     * @param BidDocument $document
     *
     * @return JsonResponse
     */
    public function generate(BidDocument $document): JsonResponse
    {
        return ApiResponse::success(BidDocumentService::generate($document));
    }

    /**
     * @param BidDocument $document
     *
     * @return JsonResponse|BinaryFileResponse
     */
    public function download(BidDocument $document): JsonResponse|BinaryFileResponse
    {
        $file = BidDocumentService::getDocumentFile($document);
        if (empty($file)) {
            return ApiResponse::notFound('Файл не найден');
        }
        $downloadDocumentFile = (new DownloadDocumentFileResource($file))->toArray(new Request());

        return ApiResponse::download(
            $downloadDocumentFile['path'],
            $downloadDocumentFile['title'],
            ['Content-Type' => $downloadDocumentFile['mime']]
        );
    }

    /**
     * Удалить документ (файлы документа)
     *
     * @param BidDocument $document
     *
     * @return JsonResponse
     */
    public function remove(BidDocument $document): JsonResponse
    {
        return ApiResponse::success(
            BidDocumentService::remove($document),
        );
    }
}
