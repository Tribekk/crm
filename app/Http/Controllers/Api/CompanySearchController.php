<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Service\CompanySearch\CompanySearchService;
use Illuminate\Http\JsonResponse;

/**
 *
 */
class CompanySearchController extends Controller
{
    /**
     *  Метод для получения данных банка по БИК
     *
     * @param string $inn
     *
     * @return JsonResponse
     * @throws \Exception
     */
    public function search(string $inn): JsonResponse
    {
        $companies = (new CompanySearchService($inn))->search();
        return ApiResponse::success($companies);
    }

}
