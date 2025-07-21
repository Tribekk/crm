<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\ApiResponse;
use App\Http\Requests\Agent\AgentListRequest;
use App\Http\Requests\Agent\CreateAgentRequest;
use App\Http\Requests\Agent\UpdateAgentRequest;
use App\Http\Resources\Agent\AgentCollectionPaginateResources;
use App\Http\Resources\Agent\AgentCollectionResources;
use App\Http\Resources\Agent\AgentDealsResource;
use App\Http\Resources\Agent\AgentResources;
use App\Http\Resources\Entity\EntityFullResource;
use App\Models\Agent;
use App\Models\User;
use App\Service\Agent\AgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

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
        private AgentService $service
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
        $result = $this->service->list($request->transform());
        if ($result instanceof Collection) {
            return ApiResponse::success(AgentCollectionResources::collection($result));
        }
        return ApiResponse::success(new AgentCollectionPaginateResources($result));
    }

    /**
     * Получить список ЮЛ агентов
     *
     * @return JsonResponse
     */
    public function entities(): JsonResponse
    {
        return ApiResponse::success(EntityFullResource::collection($this->service->entitiesList()));
    }

    /**
     * Получить агента
     *
     * @param Agent $agent
     *
     * @return JsonResponse
     */
    public function get(Agent $agent): JsonResponse
    {
        return ApiResponse::success(new AgentResources($agent));
    }

    /**
     * Создать агента
     *
     * @param CreateAgentRequest $request
     *
     * @return JsonResponse
     */
    public function store(CreateAgentRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        return ApiResponse::success(new AgentResources($this->service->create($request, $user)));
    }

    /**
     * Сохранить данные агента
     *
     * @param Agent              $agent
     * @param UpdateAgentRequest $request
     *
     * @return JsonResponse
     */
    public function update(Agent $agent, UpdateAgentRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $agent = $this->service->update($agent, $request, $user);
        return ApiResponse::success(new AgentResources($agent));
    }

    /**
     * Удалить агента
     *
     * @param Agent $agent
     *
     * @return JsonResponse
     */
    public function delete(Agent $agent): JsonResponse
    {
        $this->service->delete($agent);
        return ApiResponse::success();
    }

    /**
     * Получить сделки Агента
     *
     * @param Agent $agent
     *
     * @return JsonResponse
     */
    public function getDeals(Agent $agent): JsonResponse
    {
        return ApiResponse::success(AgentDealsResource::collection($this->service->getDeals($agent)));
    }

    /**
     * Получить сделки Агента
     *
     * @param Agent $agent
     *
     * @return JsonResponse
     */
    public function getDealStatistics(Agent $agent): JsonResponse
    {
        return ApiResponse::success($this->service->getDealStatistics($agent));
    }
}
