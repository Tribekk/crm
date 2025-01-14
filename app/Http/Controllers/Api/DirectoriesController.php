<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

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
            'managers' =>  User::role('Менеджер по заявке')->get(),
            'agents' => User::where('type', 'agent')->get(),
        ]);
    }
}
