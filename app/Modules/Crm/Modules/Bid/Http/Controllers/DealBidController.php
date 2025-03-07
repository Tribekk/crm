<?php

namespace App\Modules\Crm\Modules\Bid\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Bid\Http\Requests\BidStatusChangeRequest;
use App\Modules\Crm\Modules\Bid\Http\Requests\CreateBidRequest;
use App\Modules\Crm\Modules\Bid\Http\Resources\DealBidResource;
use App\Modules\Crm\Modules\Bid\Repository\DealBidRepository;
use App\Modules\Crm\Modules\Bid\Service\DealBidService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class DealBidController extends Controller
{
    /**
     * @param CrmDeal           $deal
     * @param DealBidRepository $repository
     *
     * @return JsonResponse
     */
    public function get(CrmDeal $deal, DealBidRepository $repository): JsonResponse
    {
        return ApiResponse::success(DealBidResource::collection($repository->getByDeal($deal)));
    }

    /**
     * @param CrmDeal          $deal
     * @param CreateBidRequest $request
     * @param DealBidService   $service
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function create(CrmDeal $deal, CreateBidRequest $request, DealBidService $service): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $bid = $service->create(
            $deal,
            $request->purchase,
            $request->sum,
            $request->finishDate,
            $request->product,
            $request->type,
            $user
        );
        return ApiResponse::success($bid);
    }

    /**
     * @param BidStatusChangeRequest $request
     * @param DealBidService         $service
     *
     * @return JsonResponse
     */
    public function statusChange(BidStatusChangeRequest $request, DealBidService $service): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        return ApiResponse::success(
            $service->statusChange(
                $request->parent_bid_id,
                $request->bid_id,
                $request->bank,
                $request->status,
                $user
            )
        );
    }
}
