<?php

namespace App\Modules\History\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\History\Http\Resources\RecordResource;
use App\Modules\History\Repository\HistoryRepository;
use Illuminate\Http\JsonResponse;

class CompanyHistoryController extends Controller
{
    public function __construct(private readonly HistoryRepository $repository)
    {
    }

    /**
     * @param CrmCompany $company
     *
     * @return JsonResponse
     */
    public function index(CrmCompany $company): JsonResponse
    {
        $history = $this->repository->getByCompany($company);
        return ApiResponse::success(RecordResource::collection($history));
    }
}
