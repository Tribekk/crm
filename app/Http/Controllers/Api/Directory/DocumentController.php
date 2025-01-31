<?php

namespace App\Http\Controllers\Api\Directory;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\CreateDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentPriorityRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use App\Http\Resources\Document\DocumentResource;
use App\Models\Document;
use App\Service\Document\DocumentService;
use Illuminate\Http\JsonResponse;

class DocumentController extends Controller
{
    public function __construct(private DocumentService $service)
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success(DocumentResource::collection($this->service->getAll()));
    }

    public function get(Document $document): JsonResponse
    {
        return ApiResponse::success(new DocumentResource($document));
    }

    public function create(CreateDocumentRequest $request): JsonResponse
    {
        $document = $this->service->create($request);
        return ApiResponse::success(new DocumentResource($document));
    }

    public function update(Document $document, UpdateDocumentRequest $request): JsonResponse
    {
        $document = $this->service->update($document, $request);
        return ApiResponse::success(new DocumentResource($document));
    }

    public function delete(Document $document): JsonResponse
    {
        return ApiResponse::success($this->service->delete($document));
    }

    public function priority(UpdateDocumentPriorityRequest $request): JsonResponse
    {
        $this->service->priority($request);
        return ApiResponse::success(DocumentResource::collection($this->service->getAll()));
    }
}
