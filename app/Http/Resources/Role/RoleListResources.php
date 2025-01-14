<?php

declare(strict_types=1);

namespace App\Http\Resources\Role;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class RolesResources
 *
 * @package App\Http\Resources\Role
 *
 * @mixin LengthAwarePaginator
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RoleListResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'currentPage' => $this->currentPage(),
            'lastPage' => $this->lastPage(),
            'total' => $this->total(),
            'itemsPerPage' => $this->perPage(),
            'items' => SingleRoleListResources::collection($this->getCollection()),
        ];
    }
}
