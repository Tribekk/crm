<?php

declare(strict_types=1);

namespace App\Http\Resources\Role;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

/**
 * Class RoleResources
 *
 * @package App\Http\Resources\Role
 *
 * @mixin Role
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RoleResources extends JsonResource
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
            'permissions' => collect($this->permissions)->pluck('id')
        ];
    }

}
