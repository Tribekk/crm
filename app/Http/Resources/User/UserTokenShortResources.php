<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserTokenResources
 *
 * @package App\Http\Resources\User
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UserTokenShortResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'createdAt' => $this->created_at ?? null,
            'expiresAt' => $this->expires_at ?? null,
        ];
    }

}
