<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Class DirectoriesController
 *
 * @package App\Http\Controllers
 */
class DirectoriesController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'managers' => [],
            'agents' => [],
        ]);
    }
}
