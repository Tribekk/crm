<?php

namespace App\Crm\Modules\Bid\Http\Controllers;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealBid;
use App\Crm\Modules\Bid\Http\Requests\CreateBidRequest;
use App\Crm\Modules\Bid\Repository\DealBidRepository;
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
        return ApiResponse::success($repository->getByDeal($deal));
    }

    /**
     * @param CreateBidRequest $request
     *
     * @return JsonResponse
     */
    public function create(CreateBidRequest $request): JsonResponse
    {
        return ApiResponse::success();
    }
}
