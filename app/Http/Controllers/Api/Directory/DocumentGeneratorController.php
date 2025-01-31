<?php

namespace App\Http\Controllers\Api\Directory;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentGenerator\UpdateDocumentGeneratorRequest;
use App\Http\Requests\DocumentGenerator\UploadTemplateRequest;
use App\Http\Resources\Document\DocumentGeneratorResource;
use App\Http\Resources\Document\DocumentGeneratorUploadTemplateResource;
use App\Models\Document;
use App\Models\DocumentGenerator;
use App\Service\Document\DocumentGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentGeneratorController extends Controller
{
    public function __construct(private DocumentGeneratorService $service)
    {
    }

    public function index(Document $document): JsonResponse
    {
        return ApiResponse::success(DocumentGeneratorResource::collection($this->service->getAll($document)));
    }

    public function update(UpdateDocumentGeneratorRequest $request): JsonResponse
    {
        $this->service->update($request);
        return ApiResponse::success();
    }

    public function upload(UploadTemplateRequest $request): JsonResponse
    {
        $template = $this->service->upload($request);
        return ApiResponse::success(new DocumentGeneratorUploadTemplateResource($template));
    }

    public function download(DocumentGenerator $generator): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($generator->template));
    }
}
