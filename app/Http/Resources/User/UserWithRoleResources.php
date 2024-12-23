<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Enums\UserTypeEnum;
use App\Http\Resources\AdminUser\AdminUserResource;
use App\Http\Resources\AgentShortResources;
use App\Http\Resources\Wallet\WalletResources;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserWithRoleResources

 *
 * @mixin \App\Models\User
 *
 * @package App\Http\Resources\User
 * @author  yzen.dev
 */
class UserWithRoleResources extends JsonResource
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
            'fioStr' => $this->fio,
            'lastName' => $this->last_name,
            'firstName' => $this->first_name,
            'middleName' => $this->middle_name,
            'gender' => $this->gender,
            'timezone' => $this->timezone,
            'type' => $this->type,
            'email' => $this->email,
            'phone' => $this->phone,
            'blocked' => $this->is_blocked,
            'createdAt' => $this->created_at,
            'roles' => $this->roles->pluck('name'),
            'departmentId' => $this->department_id,
            'isSeniority' => $this->is_seniority,
            'dateEmployment' => $this->date_employment ? $this->date_employment->format('d.m.Y') : null,
            'balance' => $this->balance,
        ];


        return $data;
    }

}
