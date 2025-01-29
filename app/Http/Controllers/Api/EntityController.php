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
class EntityController extends Controller
{
    /**
     *  Метод для получения данных банка по БИК
     *
     * @return JsonResponse
     * @throws GuzzleException
     */
    public function getBankInformationByBik(): JsonResponse
    {
        $data = RobotSource::getBankInfoByBIK(request()->bik);
        return ApiResponse::response($data->status, $data->data ?? null);
    }

}
