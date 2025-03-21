<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Models\User\UserMailSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserWithRoleResources
 *
 * @mixin User
 *
 * @package App\Http\Resources\User
 * @author  yzen.dev
 */
class UserWithRoleResources extends JsonResource
{
    public function __construct(
        private readonly User $user
    )
    {
        parent::__construct($user);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->user->id,
            'fioStr' => $this->user->fio,
            'lastName' => $this->user->last_name,
            'firstName' => $this->user->first_name,
            'middleName' => $this->user->middle_name,
            'gender' => $this->user->gender,
            'timezone' => $this->user->timezone,
            'type' => $this->user->type,
            'email' => $this->user->email,
            'phone' => $this->user->phone,
            'blocked' => $this->user->is_blocked,
            'createdAt' => $this->user->created_at,
            'roles' => $this->user->roles->pluck('name'),
            'departmentId' => $this->user->department_id,
            'positionId' => $this->user->position_id,
            'isSeniority' => $this->user->is_seniority,
            'dateEmployment' => $this->user->date_employment?->format('d.m.Y'),
            'balance' => $this->user->balance,
            'curatorId' => $this->user->curator_id,
            'curator' => $this->user->curator,
            'mailSetting' => UserMailSettingResources::make($this->user->mailSetting ?? new UserMailSetting()),
        ];

        if ($this->type === UserTypeEnum::TYPE_AGENT) {
            $data['entity'] = $this->entity ? UserEntityResources::make($this->entity) : null;
        }

        return $data;
    }

}
