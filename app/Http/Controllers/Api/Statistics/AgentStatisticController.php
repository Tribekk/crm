<?php

namespace App\Http\Controllers\Api\Statistics;

use App\Http\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Repository\Agent\AgentUserRepository;

/**
 * Class StatisticController
 *
 * @package App\Http\Controllers
 */
class AgentStatisticController extends Controller
{
    /**
     * StatisticController constructor.
     *
     * @param \App\Repository\Agent\AgentUserRepository $agentRepository
     */
    public function __construct(
        private AgentUserRepository $agentRepository,
    ) {
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStatistics(Request $request): JsonResponse
    {
        $data = $this->agentRepository->getStatistics($request);
        return ApiResponse::success($data);
    }

}
