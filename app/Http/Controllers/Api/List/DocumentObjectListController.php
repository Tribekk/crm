<?php

namespace App\Http\Controllers\Api\List;

use App\Enums\Document\DocumentObjectEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DocumentObjectListController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(DocumentObjectEnum::list());
    }
}
