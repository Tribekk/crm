<?php

namespace App\Http\Controllers\Api\List;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Personnel\Enums\TimeSheetType;
use Illuminate\Http\JsonResponse;

class TimeSheetTypeController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(TimeSheetType::list());
    }
}
