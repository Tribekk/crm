<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserListItemResources
 *
 * Сокращенная информация о пользователе
 *
 * @mixin User
 *
 * @package App\Http\Resources\User
 * @author  yzen.dev
 */
class UserListItemResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'fio' => $this->fio,
            'email' => $this->email,
            'phone' => $this->phone,
            'blocked' => $this->is_blocked,
            'roles' => $this->roles,
            'createdAt' => $this->created_at,
            'dateDismissal' => $this->date_dismissal,
            'departmentId' => $this->department_id,
            'departmentTitle' => $this->department->title ?? null,
            'positionId' => $this->position_id,
            'positionTitle' => $this->position->title ?? null,
        ];
    }

}
