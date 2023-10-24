<?php

namespace App\Http\Controllers\Api\Users;

use App\Models\User;
use App\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use App\Http\Resources\Access\RoleResources;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Http\Resources\Access\RoleStatResources;
use App\Http\Resources\Access\FullRoleResources;
use App\Http\Resources\Access\PermissionResources;
use App\Http\Requests\Access\UpdateUserPermissionRequest;
use Modules\Telegram\Logger\Template\BusinessNotificationTemplate;

/**
 * Class PermissionController
 *
 * @package App\Http\Controllers
 */
class PermissionController extends Controller
{
    /**
     * Получить все права пользователя которые у него есть через роли, так и на прямую назначенные.
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function getPermissionByUser(User $user): JsonResponse
    {
        $data['roles'] = $user->roles()->get()->pluck('name');
        $data['permissions'] = $user->getAllPermissions()
            ->pluck('name');
        return ApiResponse::success($data);
    }

    /**
     * Получение роли
     *
     * @param \Spatie\Permission\Models\Role $role
     *
     * @return JsonResponse
     */
    public function showRole(Role $role): JsonResponse
    {
        $data = $role->toArray();
        $data['countUser'] = DB::table('model_has_roles')
            ->selectRaw('count(*)')
            ->where('role_id', '=', $role->id)
            ->first()->count ?? 0;
        $data['permissions'] = $role->getAllPermissions()->pluck('name');

        return ApiResponse::success(FullRoleResources::make($data));
    }

    /**
     * Сохранение изменений по роли
     *
     * @param UpdateRoleRequest $updateRoleRequest
     * @param Role $role
     *
     * @return JsonResponse
     */
    public function saveRole(UpdateRoleRequest $updateRoleRequest, Role $role): JsonResponse
    {
        $role->syncPermissions($updateRoleRequest->permissions);
        BusinessNotificationTemplate::handle('Изменен набор прав у роли *' . trans('role.' . $role->name) . '*', true);

        return ApiResponse::success();
    }

    /**
     * Получить список ролей
     *
     * @return JsonResponse
     */
    public function roleListStat(): JsonResponse
    {
        $query = Role::query()
            ->selectRaw('roles.id,roles.name, COUNT(model_has_roles.model_id) FILTER (WHERE model_has_roles.model_id IS NOT NULL) as count_user')
            ->leftJoin('model_has_roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->groupBy('id')
            ->orderBy('id');

        if (\Auth::user()->hasRole('super-admin')) {
            $data = $query->get();
        } else {
            $data = $query->whereNotIn('name', ['super-admin'])->get();
        }

        return ApiResponse::success(RoleStatResources::collection($data));
    }

    /**
     * Получить список ролей
     *
     * @return JsonResponse
     */
    public function roleList(): JsonResponse
    {
        if (\Auth::user()->hasRole('super-admin')) {
            $data = Role::all();
        } else {
            $data = Role::whereNotIn('name', ['super-admin'])->get();
        }

        return ApiResponse::success(RoleResources::collection($data));
    }

    /**
     * Получить список прав
     *
     * @return JsonResponse
     */
    public function permissionList(): JsonResponse
    {
        $data = Permission::query()
            ->where('name', 'NOT ILIKE', '%feature.%')
            ->get();

        return ApiResponse::success(PermissionResources::collection($data));
    }

    /**
     * Получить список новых фич
     *
     * @return JsonResponse
     */
    public function featureList(): JsonResponse
    {
        $data = Permission::where('name', 'ILIKE', '%feature.%')->get();

        return ApiResponse::success(PermissionResources::collection($data));
    }

    /**
     * Изменить права доступа у пользователя
     *
     * @param User $user
     * @param UpdateUserPermissionRequest $request
     *
     * @return JsonResponse
     */
    public function updatePermissionUser(User $user, UpdateUserPermissionRequest $request): JsonResponse
    {
        $user->syncRoles($request->roles);
        $user->syncPermissions($request->permissions);

        $data['roles'] = $user->roles()->get()->pluck('name');
        $data['permissions'] = $user->getAllPermissions()->pluck('name');

        BusinessNotificationTemplate::handle('Изменены права доступа для пользователя *' . $user->fio . '*', true);

        return ApiResponse::success($data);
    }

}
