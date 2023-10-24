<?php

namespace App\Http\Controllers\Api\Bids;

use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use Illuminate\Http\Request;
use App\Enums\BidStatusEnum;
use App\ActivityEvents\BidEvent;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;

class BidStatusController extends Controller
{
    /**
     * @param Bid $bid
     * @param AnketaFieldsService $service
     *
     * @return JsonResponse
     */
    public function decline(Bid $bid, Request $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::BANK_DECLINED);
        $reason = $request->input('comment');
        $bid->status = BidStatusEnum::BANK_DECLINED;
        $bid->reasons_refusal = $reason;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @param AnketaFieldsService $service
     *
     * @return JsonResponse
     */
    public function notActual(Bid $bid, Request $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::CLIENT_DECLINED);
        $reason = $request->input('reason');
        $bid->status = BidStatusEnum::CLIENT_DECLINED;
        $bid->reasons_refusal = $reason;
        $bid->save();
        //SourceFacadeFactory::get($bid->bank_slug)->bidNotActual($bid->external_id, $reason);

        return ApiResponse::success();
    }

}
