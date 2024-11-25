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
class UserTokenResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'createdAt' => $this->accessToken->created_at,
            'expiresAt' => $this->accessToken->expires_at,
            'token' => $this->plainTextToken,
        ];
    }

}
