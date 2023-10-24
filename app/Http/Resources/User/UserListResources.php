<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserListResources
 *
 * Список пользователей
 *
 * @mixin \Illuminate\Pagination\LengthAwarePaginator
 *
 * @package App\Http\Resources\User
 * @author yzen.dev
 */
class UserListResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'currentPage' => $this->currentPage(),
            'lastPage' =>  $this->lastPage(),
            'total' => $this->total(),
            'itemsPerPage' => $this->perPage(),
            'items' => UserListItemResources::collection($this->getCollection()),
        ];
    }
    
}
