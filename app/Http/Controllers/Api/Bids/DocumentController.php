<?php

namespace App\Http\Controllers\Api\Bids;

use App\ActivityEvents\BidEvent;
use App\Enums\DocumentTagEnum;
use App\Helpers\FileHelper;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Documents\DownloadDocumentRequest;
use App\Http\Requests\Documents\UploadDocumentRequest;
use App\Http\Requests\Documents\UploadFileRequest;
use App\Models\Bids\Bid;
use App\Service\Bid\BidService;
use App\Service\Bid\DataSpread\DataSpreader;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    /**
     * Загрузить документ
     *
     * @param Bid                   $bid
     * @param UploadDocumentRequest $request
     * @param BidService            $bidService
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function upload(Bid $bid, UploadDocumentRequest $request, BidService $bidService)
    {
        $document = $bid->document($request->name);
        $document->remove()
            ->setTitle($request->title)
            ->unsign();

        $directory = "bids/{$bid->id}/documents";

        $fileName = FileHelper::generateBasenameWithStamp("{$document->name}.{$request->file->getClientOriginalExtension()}");

        $document
            ->applyTag(DocumentTagEnum::IS_ORIGINAL())
            ->putUploadedFile($directory . "/" . $fileName, $request->file)
            ->save();

        if ($bid->is_multi_bank_master_bid) {
            (new DataSpreader($bid, $bid->multiBankChildBids))->spreadDocument($document);
        } elseif ($bid->isMultiBid()) {
            (new DataSpreader($bid, $bid->adjacentBids))->spreadDocument($document);
        }

        return ApiResponse::success($document);
    }

    /**
     * TODO: добавить метод uploadDocument, не привязанный к пакету, и вынести туда общий код
     *
     * @param Bid                                                $bid
     * @param \App\Http\Requests\Documents\UploadDocumentRequest $request
     * @param \App\Service\Bid\BidService                        $bidService
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function uploadQuestionnaireDocument(
        Bid                   $bid,
        UploadDocumentRequest $request,
        BidService            $bidService
    ): JsonResponse
    {
        $document = $bid->document($request->name);
        $document->remove()
            ->setTitle($request->title)
            ->unsign();

        $directory = $bidService->getDocumentDirectory($bid->id);
        $fileName = FileHelper::generateBasenameWithStamp("{$document->name}.{$request->file->getClientOriginalExtension()}");

        $document
            ->applyTag(DocumentTagEnum::IS_ORIGINAL())
            ->putUploadedFile($directory . "/" . $fileName, $request->file)
            ->save();

        if ($bid->is_multi_bank_master_bid) {
            (new DataSpreader($bid, $bid->multiBankChildBids))->spreadDocument($document);
        } elseif ($bid->isMultiBid()) {
            (new DataSpreader($bid, $bid->adjacentBids))->spreadDocument($document);
        }

        return ApiResponse::success();
    }

    /**
     * @param Bid               $bid
     * @param UploadFileRequest $request
     * @param DocumentService   $service
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function uploadQuestionnaireDynamicDocument(
        Bid                                       $bid,
        UploadQuestionnaireDynamicDocumentRequest $request,
        DocumentService                           $service,
    ): JsonResponse
    {
        $service->addDocumentToDynamicQuestionnairePackage($bid, $request->file, $request->name);

        return ApiResponse::success();
    }

    /**
     * @param Bid    $bid
     * @param string $documentName
     *
     * @return JsonResponse
     */
    public function deleteQuestionnaireDynamicDocument(
        Bid                                       $bid,
        DeleteQuestionnaireDynamicDocumentRequest $request
    ): JsonResponse
    {
        $bid->document($request->documentName)->unsign()->remove()->delete();

        return ApiResponse::success();
    }

    /**
     * @param Bid    $bid
     * @param string $documentName
     *
     * @return JsonResponse
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function generateDocument(Bid $bid, string $documentName): JsonResponse
    {
        $packageService = new PackageService();

        $packageDocument = $packageService->findDocumentByName($bid, $documentName);

        if (!$packageDocument) {
            return ApiResponse::badRequest(["Неизвестный документ $documentName"]);
        }

        GeneratorFactory::for($bid)->applyToGroup()->generate($packageDocument);
        return ApiResponse::success();
    }

    /**
     * @param Bid                     $bid
     * @param DownloadDocumentRequest $request
     *
     * @return BinaryFileResponse
     */
    public function downloadDocument(Bid $bid, DownloadDocumentRequest $request): BinaryFileResponse
    {
        BidEvent::downloadDocument($bid, $request->name);
        $document = $bid->document($request->name);
        $fileName = Str::of(($document->title ?: $request->name) . '.' . $document->extension())->replace('/', '-');

        $filePath = Storage::disk('local')->path($document->path);
        $mime = File::mimeType($filePath);

        return ApiResponse::download($filePath, $fileName, ['Content-Type' => $mime]);
    }

    /**
     * @param Bid                         $bid
     * @param \App\Service\Bid\BidService $bidService
     *
     * @return BinaryFileResponse
     */
    public function downloadFreshAnketa(Bid $bid, BidService $bidService): BinaryFileResponse
    {
        $location = $bidService->refreshAnketa($bid);

        $downloadName = 'Анкета.' . File::extension($location);
        return ApiResponse::download(Storage::disk('local')->path($location), $downloadName);
    }

    /**
     * @param Bid                         $bid
     * @param YoRobotBidService           $yorobotService
     * @param \App\Service\Bid\BidService $bidService
     *
     * @return JsonResponse
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function refreshAnketa(Bid $bid, BidService $bidService): JsonResponse
    {
        $bidService->refreshAnketaForGroup($bid);

        return ApiResponse::success();
    }

    /**
     * @param Bid                         $bid
     * @param \App\Service\Bid\BidService $bidService
     *
     * @return JsonResponse
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function refreshAnketaGeneratableDocuments(Bid $bid, BidService $bidService): JsonResponse
    {
        $bidService->refreshAnketaGeneratableDocumentsForGroup($bid);

        return ApiResponse::success();
    }

    /**
     * @param Bid                                            $bid
     * @param YoRobotBidService                              $service
     * @param \App\Http\Requests\Bid\DownloadTemplateRequest $request
     *
     * @return \Illuminate\Http\Response
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function downloadTemplate(Bid $bid, YoRobotBidService $service, DownloadTemplateRequest $request): Response
    {
        $service->setHost($bid->source);

        $response = $service->downloadDocumentTemplate($bid->external_id, $request->template_name);

        $headers = [
            'Content-Type' => $response['headers']['Content-Type'] ?? 'application/octet-stream',
            'Content-Disposition' => $response['headers']['Content-Disposition'] ?? 'attachment',
        ];

        return response($response['content'], 200, $headers);
    }

    /**
     * @param Bid                                   $bid
     * @param \App\Service\Yorobot\DocumentsService $service
     *
     * @return JsonResponse
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function uploadDocumentsWithSignatures(Bid $bid, DocumentsService $service): JsonResponse
    {
        SourceFacadeFactory::get($bid->bank_slug)->preAcceptOfferUploadDocumentsToBank($bid);

        return ApiResponse::success();
    }

    public function reloadOffersDocumentsFromBank(Bid $bid): JsonResponse
    {
        SourceFacadeFactory::get($bid->bank_slug)->downloadOfferDocuments($bid);

        return ApiResponse::success();
    }

    public function reloadAutogeneratedDocumentsFromBank(Bid $bid): JsonResponse
    {
        SourceFacadeFactory::get($bid->bank_slug)->refreshGeneratableDocuments($bid);

        return ApiResponse::success();
    }

    /**
     * Отправить документы в банк
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function sendDocumentsInBank(Bid $bid): JsonResponse
    {
        // обновляем анкету и документы в цифровом профиле
        // TODO при переходе на работу с ЦП убрать
        if (config('services.work_df')) {
            UpdateQuestionnaireJob::dispatch($bid->id, DigitalFaceAttribute::WEIGHT_LOW);
            UpdateDocumentsJob::dispatch($bid->id, DigitalFaceAttribute::WEIGHT_LOW);
        }

        // todo пока не ясно понадобится ли эта фича кому-то ещё, поэтому пока исключительно Киви
        UploadDocumentsJob::dispatch($bid->id, false);

        return ApiResponse::success();
    }
}
