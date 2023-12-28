<?php

namespace App\Http\Controllers\Api\Bids;

use App\ActivityEvents\BidEvent;
use App\Enums\DocumentTagEnum;
use App\Helpers\FileHelper;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Documents\DownloadDocumentRequest;
use App\Http\Requests\Documents\UploadDocumentRequest;
use App\Http\Resources\Document\BidDocumentResourceCollection;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Repository\Bid\Documents\BidDocumentRepository;
use App\Service\Bid\DataSpread\DataSpreader;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
        /** @var User $user */
        $user = Auth::user();
        $documents = (new BidDocumentRepository($bid, $user))->get();
        return ApiResponse::success(new BidDocumentResourceCollection($documents));
    }

    /**
     * Загрузить документ
     *
     * @param Bid                   $bid
     * @param UploadDocumentRequest $request
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function upload(Bid $bid, UploadDocumentRequest $request): JsonResponse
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
            ->setComment()
            ->save();

        if ($bid->is_multi_bank_master_bid) {
            (new DataSpreader($bid, $bid->multiBankChildBids))->spreadDocument($document);
        } elseif ($bid->isMultiBid()) {
            (new DataSpreader($bid, $bid->adjacentBids))->spreadDocument($document);
        }

        return ApiResponse::success($document);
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
}
