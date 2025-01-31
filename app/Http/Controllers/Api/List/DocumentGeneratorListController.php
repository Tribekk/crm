<?php

namespace App\Http\Controllers\Api\List;

use App\Enums\Document\DocumentGeneratorEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DocumentGeneratorListController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(DocumentGeneratorEnum::list());
    }
}
