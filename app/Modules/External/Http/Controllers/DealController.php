<?php

namespace App\Modules\External\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\External\Http\Requests\Deal\CreateBgDealByWPFormRequest;
use App\Modules\External\Http\Requests\Deal\CreateCreditDealByWPFormRequest;
use App\Modules\External\Http\Requests\Deal\SipuniEventRequest;
use App\Modules\External\Service\ExternalDealService;
use App\Modules\External\Service\ExternalSipuniService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class DealController extends Controller
{
    public function createBgByWPForm(CreateBgDealByWPFormRequest $request, ExternalDealService $service): JsonResponse
    {
        Log::debug('CREATE BG BY WP FORM ' . PHP_EOL, [
            'dto' => $request->toDto(),
            'comment' => $request->toComment()
        ]);
        return ApiResponse::success($service->createByWPForm($request->toDto(), $request->toComment()));
    }

    public function createCreditByWPForm(CreateCreditDealByWPFormRequest $request, ExternalDealService $service): JsonResponse
    {
        Log::debug('CREATE CREDIT BY WP FORM ' . PHP_EOL, [
            'dto' => $request->toDto(),
            'comment' => $request->toComment()
        ]);
        return ApiResponse::success($service->createByWPForm($request->toDto(), $request->toComment()));
    }

    /**
     * @throws Exception
     */
    public function sipuniEvent(SipuniEventRequest $request, ExternalSipuniService $service): JsonResponse
    {
        Log::channel('sipuni')->debug('[SIPUNI] REQUEST' . PHP_EOL, [
            $request->toArray()
        ]);
        $service->event($request->toDto());
        return ApiResponse::success(['success' => true]);
    }
}
