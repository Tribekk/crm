<?php

namespace App\Http\Controllers\Api\List;

use App\Enums\OPFEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class OpfListController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(OPFEnum::list());
    }
}
