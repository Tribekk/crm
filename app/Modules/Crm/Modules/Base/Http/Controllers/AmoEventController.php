<?php

namespace App\Modules\Crm\Modules\Base\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AmoEventController extends Controller
{
    public function dealAdded(Request $request): JsonResponse
    {
        Log::channel('amo-webhook')->info('[AMO WEBHOOK]  ' . PHP_EOL, [
            'request' => $request,
            'all' => $request->all()
        ]);
        return ApiResponse::success();
    }
}
