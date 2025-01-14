<?php

namespace App\Http\Controllers\Api\Users;

use App\Models\User;
use App\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Repository\Agent\AgentUserRepository;
use App\Http\Resources\Manager\ManagerResources;
use App\Http\Resources\Agent\AgentUserResources;

/**
 * Class ManagerController
 *
 * @package App\Http\Controllers
 */
class ManagerController extends Controller
{
    /**
     * UserAdminController constructor.
     *
     * @param AgentUserRepository $agentUserRepository
     */
    public function __construct(
        private AgentUserRepository $agentUserRepository,
    ) {
    }

    /**
     * Получить список менеджеров
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $data = User::role('Менеджер по заявке')->get();
        return ApiResponse::success(ManagerResources::collection($data));
    }

    /**
     * Получить список агентов
     *
     * @return JsonResponse
     */
    public function getAgents(User $manager)
    {
        $agents = $this->agentUserRepository->getAllByCurator($manager->id);
        return ApiResponse::success(AgentUserResources::collection($agents));
    }
}
