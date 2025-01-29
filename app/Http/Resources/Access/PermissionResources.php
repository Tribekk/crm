<?php

declare(strict_types=1);

namespace App\Http\Resources\Access;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class PermissionResources
 *
 * Сокращенная информация о доступе
 *
 * @mixin Permission
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class PermissionResources extends JsonResource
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
            'title' => trans('permission.' . $this->name),
            'section' => $this->section,
        ];

    }

}
