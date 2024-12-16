<?php

namespace App\Crm\Modules\DealAgent\Http\Controllers;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\DealAgent\Http\Resources\DealAgentResource;
use App\Crm\Modules\DealAgent\Repository\DealAgentRepository;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DealAgentController extends Controller
{
    /**
     * @param CrmDeal             $deal
     * @param DealAgentRepository $repository
     *
     * @return JsonResponse
     */
    public function get(CrmDeal $deal, DealAgentRepository $repository): JsonResponse
    {
        return ApiResponse::success(DealAgentResource::collection($repository->getByDeal($deal)));
    }
}
