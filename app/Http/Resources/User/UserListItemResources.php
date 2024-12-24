<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserListItemResources
 *
 * Сокращенная информация о пользователе
 *
 * @mixin \App\Models\User
 *
 * @package App\Http\Resources\User
 * @author  yzen.dev
 */
class UserListItemResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'fio' => $this->fio,
            'type' => $this->type,
            'email' => $this->email,
            'phone' => $this->phone,
            'blocked' => $this->is_blocked,
            'roles' => $this->roles,
            'createdAt' => $this->created_at,
            'departmentId' => $this->department_id,
            'departmentTitle' => $this->department->title ?? null,
        ];
    }

}
