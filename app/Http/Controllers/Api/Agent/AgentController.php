<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\ApiResponse;
use App\Http\Requests\Agent\AgentListRequest;
use App\Http\Resources\Agent\AgentCollectionPaginateResources;
use App\Http\Resources\Agent\AgentCollectionResources;
use App\Repository\Agent\AgentRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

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
     * Получить список агентов
     *
     * @param AgentListRequest $request
     *
     * @return JsonResponse
     */
    public function index(AgentListRequest $request): JsonResponse
    {
        $result = $this->repository->allByCriteria($request->transform());
        if ($result instanceof Collection) {
            return ApiResponse::success(AgentCollectionResources::collection($result));
        }
        return ApiResponse::success(new AgentCollectionPaginateResources($result));
    }
}
