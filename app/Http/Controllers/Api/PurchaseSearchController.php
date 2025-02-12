<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseSearch\SearchRequest;
use App\Service\CompanySearch\CompanySearchService;
use App\Source\Purchase\PurchaseSource;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;

/**
 *
 */
class PurchaseSearchController extends Controller
{
    /**
     *  Метод для получения данных по закупке
     *
     * @param SearchRequest $request
     *
     * @return JsonResponse
     * @throws GuzzleException
     */
    public function search(SearchRequest $request): JsonResponse
    {
        $source = new PurchaseSource($request->link);
        return ApiResponse::success($source->getPurchase());
    }

}
