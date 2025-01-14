<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Role\CreateRoleRequest;
use App\Http\Requests\Role\RoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Http\Resources\Role\RoleListResources;
use App\Http\Resources\Role\RoleResources;
use App\Repository\Role\RoleRepository;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Role;

/**
 * Class RoleController
 *
 * @package App\Http\Controllers\Api\Users
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RoleController extends Controller
{
    /**
     * RoleController constructor.
     *
     * @param RoleRepository $roleRepository
     */
    public function __construct(
        private readonly RoleRepository $roleRepository
    )
    {
    }

    /**
     * Получить список ролей
     *
     * @param RoleRequest $request
     *
     * @return JsonResponse
     */
    public function index(RoleRequest $request): JsonResponse
    {
        $data = $this->roleRepository->getAll($request->filter, $request->page, $request->limit);
        return ApiResponse::success(new RoleListResources($data));
    }

    /**
     * Получить роль
     *
     * @param Role $role
     *
     * @return JsonResponse
     */
    public function get(Role $role): JsonResponse
    {
        return ApiResponse::success(new RoleResources($role));
    }

    /**
     * Получить список ролей
     *
     * @param CreateRoleRequest $request
     *
     * @return JsonResponse
     */
    public function store(CreateRoleRequest $request): JsonResponse
    {
        $role = $this->roleRepository->create($request->toDto());
        return ApiResponse::success($role);
    }

    /**
     * Получить список ролей
     *
     * @param Role              $role
     * @param UpdateRoleRequest $request
     *
     * @return JsonResponse
     */
    public function update(Role $role, UpdateRoleRequest $request): JsonResponse
    {
        $role = $this->roleRepository->update($role, $request->toDto());
        return ApiResponse::success($role);
    }

    /**
     * Получить список ролей
     *
     * @param Role $role
     *
     * @return JsonResponse
     */
    public function destroy(Role $role): JsonResponse
    {
        $this->roleRepository->delete($role);
        return ApiResponse::success();
    }
}
