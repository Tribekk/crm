<?php

namespace App\Modules\Crm\Modules\Deal\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\External\CreateBgDealByWPFormRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\External\CreateCreditDealByWPFormRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\External\SipuniEventRequest;
use App\Modules\Crm\Modules\Deal\Service\ExternalDealService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ExternalDealController extends Controller
{
    public function createBgByWPForm(CreateBgDealByWPFormRequest $request, ExternalDealService $service): JsonResponse
    {
        Log::debug('CREATE BG BY WP FORM ' . PHP_EOL, [
            'dto' => $request->toDto(),
            'comment' => $request->toComment()
        ]);
        $service->createByWPForm($request->toDto(), $request->toComment());
        return ApiResponse::success();
    }

    public function createCreditByWPForm(CreateCreditDealByWPFormRequest $request, ExternalDealService $service): JsonResponse
    {
        Log::debug('CREATE CREDIT BY WP FORM ' . PHP_EOL, [
            'dto' => $request->toDto(),
            'comment' => $request->toComment()
        ]);
        $service->createByWPForm($request->toDto(), $request->toComment());
        return ApiResponse::success();
    }

    /**
     * @throws \Exception
     */
    public function sipuniEvent(SipuniEventRequest $request, ExternalDealService $service): JsonResponse
    {
        $service->sipuniEvent($request->toDto());
        return ApiResponse::success(['success' => true]);
    }
}
