<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Http\Resources\AdminUser\AdminUserResource;
use App\Http\Resources\AgentShortResources;
use App\Http\Resources\Wallet\WalletResources;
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
class UserResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        $data = [
            'id' => $this->id,
            'fio' => $this->fio,
            'type' => $this->type,
            'email' => $this->email,
            'phone' => $this->phone,
            'blocked' => $this->is_blocked,
            'createdAt' => $this->created_at,
            'wallet' => $this->wallet ? WalletResources::make($this->wallet) : null,
        ];

        return $data;
    }

}
