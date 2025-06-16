<?php

namespace App\Modules\External\Http\Controllers;

use App\Enums\Sipuni\SipuniEventEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\External\Http\Requests\Deal\CreateBgDealByWPFormRequest;
use App\Modules\External\Http\Requests\Deal\CreateCreditDealByWPFormRequest;
use App\Modules\External\Http\Requests\Deal\SipuniEventRequest;
use App\Modules\External\Service\ExternalDealService;
use App\Source\Telegram\TelegramSource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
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
     * @throws \Exception
     */
    public function sipuniEvent(SipuniEventRequest $request, ExternalDealService $service): JsonResponse
    {
        $dto = $request->toDto();

        // Звонок идет по всем менеджерам, поэтому событий "CALL" сразу много
        if ($dto->event === SipuniEventEnum::CALL) {
            if (Cache::get("SIPUNI.EVENT.CALL:{$dto->callId}")) {
                return ApiResponse::success(['success' => true]);
            }
            Cache::set("SIPUNI.EVENT.CALL:{$dto->callId}", true, 60);
        }

        if (!empty(env('ADMIN_TG_ID', null))) {
            TelegramSource::send(env('ADMIN_TG_ID', null), "SIPUNI REQUEST [{$dto->callId}]: {$dto->srcNum}");
        }

        $service->sipuniEvent($dto);
        return ApiResponse::success(['success' => true]);
    }
}
