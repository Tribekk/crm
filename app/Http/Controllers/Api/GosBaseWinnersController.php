<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class GosBaseWinnersController extends Controller
{

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function get(Request $request): JsonResponse
    {
        $data = Http::get('https://fin.yorobot.ru:9000/api/public/winners')
            ->json();

        return ApiResponse::success($data['data']);
    }

}
