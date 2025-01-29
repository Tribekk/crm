<?php

declare(strict_types=1);

namespace App\Http\Resources\Access;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Models\Role;

/**
 * Class PermissionShortResources
 *
 * Сокращенная информация о доступе
 *
 * @mixin Role
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class PermissionShortResources extends JsonResource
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
