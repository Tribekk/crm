<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Source\Robot\RobotSource;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;

/**
 *
 */
class BankSearchController extends Controller
{
    /**
     *  Метод для получения данных банка по БИК
     *
     * @param string $bik
     *
     * @return JsonResponse
     * @throws GuzzleException
     */
    public function search(string $bik): JsonResponse
    {
        $data = RobotSource::getBankInfoByBIK($bik);
        return ApiResponse::response($data->status ?? null, $data->data ?? null);
    }

}
