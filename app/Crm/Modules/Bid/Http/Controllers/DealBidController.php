<?php

namespace App\Crm\Modules\Bid\Http\Controllers;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Bid\Http\Requests\BidStatusChangeRequest;
use App\Crm\Modules\Bid\Http\Requests\CreateBidRequest;
use App\Crm\Modules\Bid\Http\Resources\DealBidResource;
use App\Crm\Modules\Bid\Repository\DealBidRepository;
use App\Crm\Modules\Bid\Service\DealBidService;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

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
     * @throws \Exception
     */
    public function create(CrmDeal $deal, CreateBidRequest $request, DealBidService $service): JsonResponse
    {
        return ApiResponse::success($service->create(
            $deal,
            $request->purchase,
            $request->sum,
            $request->finishDate,
            $request->product,
            $request->type
        ));
    }

    /**
     * @param BidStatusChangeRequest $request
     * @param DealBidService         $service
     *
     * @return JsonResponse
     */
    public function statusChange(BidStatusChangeRequest $request, DealBidService $service): JsonResponse
    {
        return ApiResponse::success(
            $service->statusChange($request->parent_bid_id, $request->bid_id, $request->bank, $request->status)
        );
    }
}
