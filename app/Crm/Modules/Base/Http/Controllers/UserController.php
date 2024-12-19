<?php

namespace App\Crm\Modules\Base\Http\Controllers;

use App\Crm\Modules\Base\Http\Resources\AgentUserResource;
use App\Crm\Modules\Base\Repository\UserRepository;
use App\Crm\Modules\Base\Http\Resources\AssignableUserResource;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function getDealAssignableUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(AssignableUserResource::collection($repository->getAllEmployeesWithDepartments()));
    }


    public function getLeaderUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(AssignableUserResource::collection($repository->getAllLeaderWithDepartments()));
    }
    public function getDealAgentUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(AgentUserResource::collection($repository->getAllAgents()));
    }
}
