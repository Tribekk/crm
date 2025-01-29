<?php

namespace App\Http\Controllers\Api\List;

use App\Enums\Document\DocumentTypeEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DocumentTypeListController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(DocumentTypeEnum::list());
    }
}
