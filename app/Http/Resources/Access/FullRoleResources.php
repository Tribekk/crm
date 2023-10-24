<?php

declare(strict_types=1);

namespace App\Http\Resources\Access;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class RoleResources
 *
 * Сокращенная информация о роли
 *
 * @mixin \Spatie\Permission\Models\Role
 *
 * @package App\Http\Resources\API
 * @author yzen.dev
 */
class FullRoleResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this['id'],
            'name' => $this['name'],
            'countUser' => $this['countUser'],
            'permissions' => $this['permissions'],
            'title' => trans('role.' . $this['name']),
        ];
    
    }

}
