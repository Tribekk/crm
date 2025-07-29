<?php

namespace App\Http\Controllers\Api\List;

use App\Enums\NotificationEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(NotificationEnum::list());
    }
}
