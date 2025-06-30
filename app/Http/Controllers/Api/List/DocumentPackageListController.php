<?php

namespace App\Http\Controllers\Api\List;

use App\Enums\Document\DocumentPackageEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DocumentPackageListController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(DocumentPackageEnum::list());
    }
}
