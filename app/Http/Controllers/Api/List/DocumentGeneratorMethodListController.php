<?php

namespace App\Http\Controllers\Api\List;

use App\Enums\Document\DocumentGeneratorMethodEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DocumentGeneratorMethodListController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(DocumentGeneratorMethodEnum::list());
    }
}
