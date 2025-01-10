<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserShortResources
 *
 * Сокращенная информация о пользователе
 *
 * @mixin User
 *
 * @package App\Http\Resources\User
 * @author  yzen.dev
 */
class UserShortResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ?? $this['id'],
            'fio' => $this->fio ?? $this['fio'],
        ];
    }

}
