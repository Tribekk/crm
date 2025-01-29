<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Bid\BidListRequest;
use App\Http\Resources\LogActivityUser\LogActivityUserListResources;
use App\Repository\LogActivityUserRepository;
use Illuminate\Http\JsonResponse;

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
     * @param LogActivityUserRepository $logRepository
     */
    public function __construct(
        private LogActivityUserRepository $logRepository
    )
    {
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
