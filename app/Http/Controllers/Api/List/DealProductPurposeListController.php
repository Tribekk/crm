<?php

namespace App\Http\Controllers\Api\List;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Enums\DealProductPurpose;
use Illuminate\Http\JsonResponse;

class DealProductPurposeListController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(DealProductPurpose::list());
    }
}
