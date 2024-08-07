<?php

namespace App\Http\Controllers\Api\Bids\Documents;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Documents\UploadDocumentRequest;
use App\Http\Resources\Document\DownloadDocumentFileResource;
use App\Models\Documents\BidOfferDocument;
use App\Service\Bid\Documents\BidDocumentService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OfferDocumentController extends Controller
{
    /**
     * Загрузить документ
     *
     * @param BidOfferDocument      $document
     * @param UploadDocumentRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function upload(BidOfferDocument $document, UploadDocumentRequest $request): JsonResponse
    {
        return ApiResponse::success(BidDocumentService::uploadFiles($document, $request->files));
    }

    /**
     * Генерировать документ
     *
     * @param BidOfferDocument $document
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function generate(BidOfferDocument $document): JsonResponse
    {
        return ApiResponse::success(BidDocumentService::generate($document));
    }

    /**
     * @param BidOfferDocument $document
     *
     * @return JsonResponse|BinaryFileResponse
     */
    public function download(BidOfferDocument $document): JsonResponse|BinaryFileResponse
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
     * @param BidOfferDocument $document
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function remove(BidOfferDocument $document): JsonResponse
    {
        return ApiResponse::success(
            BidDocumentService::remove($document),
        );
    }
}
