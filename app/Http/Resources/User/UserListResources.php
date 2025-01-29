<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class UserListResources
 *
 * Список пользователей
 *
 * @mixin LengthAwarePaginator
 *
 * @package App\Http\Resources\User
 * @author  yzen.dev
 */
class UserListResources extends JsonResource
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
            'items' => UserListItemResources::collection($this->getCollection()),
        ];
    }

}
