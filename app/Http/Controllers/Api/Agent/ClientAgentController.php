<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agent\UpdateAgentRequest;
use App\Http\Resources\Agent\AgentResources;
use App\Models\User;
use App\Notifications\Events\ChangeAgentDataNotification;
use App\Repository\Agent\DTO\UpdateAgent;
use App\Service\Agent\AgentService;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
     * @param AgentService $agentService
     */
    public function __construct(
        private AgentService $agentService
    )
    {
    }

    /**
     * Получить информацию об авторизованном агенте
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        $data = AgentResources::make($request->user()->agent);

        return ApiResponse::success($data);
    }

    /**
     * Изменить информацию об авторизованном агенте
     *
     * @param UpdateAgentRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function update(UpdateAgentRequest $request): JsonResponse
    {
        $agent = Auth::user()->agent;
        $dto = ClassTransformer::transform(UpdateAgent::class, $request->toArray());
        $agent = $this->agentService->update($agent->id, $dto);
        if (!empty($agent->curator)) {
            $agent->curator->notify(new ChangeAgentDataNotification($agent));
        }

        return ApiResponse::success();
    }
}
