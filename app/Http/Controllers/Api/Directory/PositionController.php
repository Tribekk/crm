<?php

namespace App\Http\Controllers\Api\Directory;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Position\PositionResource;
use App\Repository\Position\PositionRepository;
use Illuminate\Http\JsonResponse;

class PositionController extends Controller
{
    public function index(PositionRepository $repository): JsonResponse
    {
        $list = $repository->all();
        return ApiResponse::success(PositionResource::collection($list));
    }
}
