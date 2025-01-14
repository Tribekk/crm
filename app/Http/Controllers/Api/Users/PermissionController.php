<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Access\PermissionResources;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Permission;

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
     * Получить список прав
     *
     * @return JsonResponse
     */
    public function permissionList(): JsonResponse
    {
        $permission = PermissionResources::collection(Permission::all())->groupBy('section');
        return ApiResponse::success($permission);
    }
}
