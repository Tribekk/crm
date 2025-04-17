<?php

namespace App\Http\Controllers\Api\Contact;

use App\Http\ApiResponse;
use App\Http\Requests\Contact\ContactListRequest;
use App\Http\Resources\Contact\ContactCollectionPaginateResources;
use App\Service\Agent\AgentService;
use App\Service\Contact\ContactService;
use Illuminate\Http\JsonResponse;

/**
 * Class ContactController
 *
 * @package App\Http\Controllers\Api\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
final readonly class ContactController
{
    public function __construct(
        private ContactService $service
    )
    {
    }

    /**
     * Получить список контактов
     *
     * @param ContactListRequest $request
     *
     * @return JsonResponse
     */
    public function index(ContactListRequest $request): JsonResponse
    {
        $result = $this->service->list($request->transform());
        return ApiResponse::success(new ContactCollectionPaginateResources($result));
    }
//
//    /**
//     * Получить агента
//     *
//     * @param Agent $agent
//     *
//     * @return JsonResponse
//     */
//    public function get(Agent $agent): JsonResponse
//    {
//        return ApiResponse::success(new AgentResources($agent));
//    }
//
//    /**
//     * Создать агента
//     *
//     * @param CreateAgentRequest $request
//     *
//     * @return JsonResponse
//     */
//    public function store(CreateAgentRequest $request): JsonResponse
//    {
//        /** @var User $user */
//        $user = Auth::user();
//        return ApiResponse::success(new AgentResources($this->service->create($request, $user)));
//    }
//
//    /**
//     * Сохранить данные агента
//     *
//     * @param Agent              $agent
//     * @param UpdateAgentRequest $request
//     *
//     * @return JsonResponse
//     */
//    public function update(Agent $agent, UpdateAgentRequest $request): JsonResponse
//    {
//        /** @var User $user */
//        $user = Auth::user();
//        return ApiResponse::success(new AgentResources($this->service->update($agent, $request, $user)));
//    }
//
//    /**
//     * Получить сделки Агента
//     *
//     * @param Agent $agent
//     *
//     * @return JsonResponse
//     */
//    public function getDeals(Agent $agent): JsonResponse
//    {
//        return ApiResponse::success(AgentDealsResource::collection($this->service->getDeals($agent)));
//    }
//
//    /**
//     * Получить сделки Агента
//     *
//     * @param Agent $agent
//     *
//     * @return JsonResponse
//     */
//    public function getDealStatistics(Agent $agent): JsonResponse
//    {
//        return ApiResponse::success($this->service->getDealStatistics($agent));
//    }
}
