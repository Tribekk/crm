<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Bid\BidListRequest;
use App\Repository\LogActivityUserRepository;
use App\Http\Resources\LogActivityUser\LogActivityUserListResources;

/**
 * Class LogActivityUserController
 *
 * @package App\Http\Controllers
 */
class LogActivityUserController extends Controller
{
    /**
     * LogFilingsController constructor.
     *
     * @param \App\Repository\LogActivityUserRepository $logRepository
     */
    public function __construct(
        private LogActivityUserRepository $logRepository
    ) {
    }

    /**
     * Получение списка заявок
     *
     * @param BidListRequest $requestIndex
     *
     * @return JsonResponse
     */
    public function index(BidListRequest $requestIndex): JsonResponse
    {
        $filter = $requestIndex->toArray();
        $data = $this->logRepository->allByFilter($filter);
        return ApiResponse::success(new LogActivityUserListResources($data));
    }

}
