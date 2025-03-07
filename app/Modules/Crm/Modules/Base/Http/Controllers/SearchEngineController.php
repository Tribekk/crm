<?php

namespace App\Modules\Crm\Modules\Base\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Modules\Base\Http\Requests\SearchEngine\SearchRequest;
use App\Modules\Crm\Modules\Base\Service\SearchEngineService;
use Illuminate\Http\JsonResponse;

class SearchEngineController extends Controller
{
    public function __construct(
        private readonly SearchEngineService $service,
    )
    {
    }

    public function index(SearchRequest $request): JsonResponse
    {
        return ApiResponse::success(
            $this->service->search($request->search, $request->limit ?? null, $request->page ?? null)
        );
    }
}
