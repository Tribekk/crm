<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserLoginResource
 *
 * @property-read int    $id
 * @property-read string $name
 * @property-read string $phone
 * @property-read string $email
 * @property-read int    $role
 * @property-read string $roleName
 * @property-read bool   $isAdmin
 */
class UserLoginResource extends JsonResource
{
    /**
     * @param $request
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'role' => $this->role,
        ];
    }
}
