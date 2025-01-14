<?php

declare(strict_types=1);

namespace App\Http\Resources\Role;

use App\Http\Resources\User\UserListItemResources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class RoleResources
 *
 * @package App\Http\Resources\Role
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class SingleRoleListResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }

}
