<?php

namespace App\Modules\Crm\Modules\Deal\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\External\CreateDealRequest;
use App\Modules\Crm\Modules\Deal\Service\DealService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ExternalDealController extends Controller
{
    public function createByWPForm(CreateDealRequest $request, DealService $dealService): JsonResponse
    {
        Log::debug('CREATE BY WP FORM ' . PHP_EOL, $request->all());
//        $deal = $dealService->create($request->toSaveDealDto());
//        return ApiResponse::success(new DealFullResource($deal));
        return ApiResponse::success();
    }
}
