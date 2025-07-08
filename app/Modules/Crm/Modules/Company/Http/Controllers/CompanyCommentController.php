<?php

namespace App\Modules\Crm\Modules\Company\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Modules\Company\Http\Requests\CreateCommentRequest;
use App\Modules\Crm\Modules\Company\Service\CompanyCommentService;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealComment\DealCommentResource;
use Illuminate\Http\JsonResponse;

class CompanyCommentController extends Controller
{
    public function __construct(private CompanyCommentService $service)
    {
    }

    /**
     * @param CrmCompany           $company
     * @param CreateCommentRequest $request
     *
     * @return JsonResponse
     */
    public function store(CrmCompany $company, CreateCommentRequest $request): JsonResponse
    {
        $comment = $this->service->create($company, $request);
        return ApiResponse::success(new DealCommentResource($comment));
    }
}
