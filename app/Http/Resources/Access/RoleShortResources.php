<?php

declare(strict_types=1);

namespace App\Http\Resources\Access;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Models\Role;

/**
 * Class RoleResources
 *
 * Сокращенная информация о роли
 *
 * @mixin Role
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class RoleShortResources extends JsonResource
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
            'name' => $this->name,
        ];

    }

}
