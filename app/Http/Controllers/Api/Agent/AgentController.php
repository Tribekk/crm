<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\ApiResponse;
use App\Http\Resources\Agent\AgentCollectionResources;
use App\Repository\Agent\AgentRepository;
use Illuminate\Http\JsonResponse;

/**
 * Class AgentController
 *
 * @package App\Http\Controllers\Api\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
final readonly class AgentController
{
    public function __construct(
        private AgentRepository $repository
    )
    {
    }

    /**
     * Получить список
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(AgentCollectionResources::collection($this->repository->all()));
    }
}
