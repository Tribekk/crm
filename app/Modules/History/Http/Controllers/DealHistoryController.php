<?php

namespace App\Modules\History\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\History\Http\Resources\RecordResource;
use App\Modules\History\Repository\HistoryRepository;
use Illuminate\Http\JsonResponse;

class DealHistoryController extends Controller
{
    public function __construct(private readonly HistoryRepository $repository)
    {
    }

    /**
     * @param CrmDeal $deal
     *
     * @return JsonResponse
     */
    public function index(CrmDeal $deal): JsonResponse
    {
        $history = $this->repository->getByDeal($deal);
        return ApiResponse::success(RecordResource::collection($history));
    }
}
