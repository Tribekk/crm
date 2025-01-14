<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Access\PermissionResources;
use App\Http\Resources\Access\RoleResources;
use App\Repository\Role\RoleRepository;
use App\Repository\User\UserRepository;
use App\Service\User\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Class PermissionController
 *
 * @package App\Http\Controllers\Api\Users
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class PermissionController extends Controller
{
    /**
     * PermissionController constructor.
     *
     * @param RoleRepository $roleRepository
     */
    public function __construct(
        private RoleRepository $roleRepository
    )
    {
    }

    /**
     * Получить список ролей
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function roleList(Request $request): JsonResponse
    {
        return ApiResponse::success(RoleResources::collection($this->roleRepository->getAll($request->toArray())));
    }

    /**
     * Получить список прав
     *
     * @return JsonResponse
     */
    public function permissionList(): JsonResponse
    {
        return ApiResponse::success(PermissionResources::collection(Permission::all()));
    }
}
