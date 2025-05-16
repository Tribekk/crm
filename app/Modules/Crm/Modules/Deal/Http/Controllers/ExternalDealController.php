<?php

namespace App\Modules\Crm\Modules\Deal\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\CreateDealRequest;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealFullResource;
use App\Modules\Crm\Modules\Deal\Service\DealService;
use Illuminate\Http\JsonResponse;

class ExternalDealController extends Controller
{
    public function create(CreateDealRequest $request, DealService $dealService): JsonResponse
    {
        $deal = $dealService->create($request->toSaveDealDto());
        return ApiResponse::success(new DealFullResource($deal));
    }
}
