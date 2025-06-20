<?php

namespace App\Modules\Crm\Modules\Deal\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\CreateCommentRequest;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealComment\DealCommentResource;
use App\Modules\Crm\Modules\Deal\Service\DealCommentService;
use Illuminate\Http\JsonResponse;

class DealCommentController extends Controller
{
    public function __construct(private DealCommentService $service)
    {
    }

    /**
     * @param CrmDeal $deal
     *
     * @return JsonResponse
     */
    public function index(CrmDeal $deal): JsonResponse
    {
        return ApiResponse::success(DealCommentResource::collection($deal->comments()->with(['user', 'files'])->get()));
    }

    /**
     * @param CrmDeal              $deal
     * @param CreateCommentRequest $request
     *
     * @return JsonResponse
     */
    public function store(CrmDeal $deal, CreateCommentRequest $request): JsonResponse
    {
        $comment = $this->service->create($deal, $request);
        return ApiResponse::success(new DealCommentResource($comment));
    }
}
