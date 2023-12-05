<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\ApiResponse;
use App\Http\Requests\Client\UpdateClientRequest;
use App\Http\Resources\Client\ClientEntityResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Service\Agent\AgentService;
use App\Http\Controllers\Controller;
use ClassTransformer\ClassTransformer;
use App\Repository\Agent\DTO\UpdateAgent;
use App\Http\Resources\Agent\AgentResources;
use App\Http\Requests\Agent\UpdateAgentRequest;
use App\Notifications\Events\ChangeAgentDataNotification;
use Illuminate\Support\Facades\Auth;

/**
 * Class AgentController
 *
 * @package App\Http\Controllers
 */
class ClientAgentController extends Controller
{
    /**
     * AgentDocumentsController constructor.
     *
     * @param \App\Service\Agent\AgentService $agentService
     */
    public function __construct(
        private AgentService $agentService
    ) {
    }

    /**
     * Получить информацию об авторизованном агенте
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        $data = AgentResources::make($request->user()->agent);

        return ApiResponse::success($data);
    }

    /**
     * Изменить информацию об авторизованном агенте
     *
     * @param \App\Http\Requests\Agent\UpdateAgentRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function update(UpdateAgentRequest $request): JsonResponse
    {
        $agent = Auth::user()->agent;
        //'id' => 'required|int|exists:agent_users,id',
        $dto = ClassTransformer::transform(UpdateAgent::class, $request->toArray());
        $agent = $this->agentService->update($agent->id, $dto);
        if (!empty($agent->curator)) {
            $agent->curator->notify(new  ChangeAgentDataNotification($agent));
        }

        return ApiResponse::success();
    }

    /**
     * Получить информацию об авторизованном клиенте
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function showClient(Request $request): JsonResponse
    {
        $data = ClientEntityResource::make(
            $request
                ->user()
                ->load(['entityUser', 'entityUser.entity'])
        );

        return ApiResponse::success($data);
    }

    /**
     * Изменить информацию об авторизованном клиенте
     *
     * @param UpdateClientRequest $request
     * @return JsonResponse
     */
    public function updateClient(UpdateClientRequest $request): JsonResponse
    {
        // если это вся информация о клиенте, то смысла создавать отдельный сервис не вижу
        /** @var User $client */
        $client = $request->user();
        $entity = $client->entityUser->entity;
        $entity->inn = $request->get('inn');
        $entity->full_name = $request->get('fullName');
        $entity->save();

        return ApiResponse::success();
    }
}
