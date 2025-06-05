<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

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
            'timezone' => $this->user->timezone,
            'email' => $this->user->email,
            'phone' => $this->user->phone,
            'blocked' => $this->user->is_blocked,
            'createdAt' => $this->user->created_at,
            'roles' => $this->user->roles->pluck('name'),
            'departmentId' => $this->user->department_id,
            'positionId' => $this->user->position_id,
            'isSeniority' => $this->user->is_seniority,
            'hasSalary' => $this->user->has_salary,
            'dateEmployment' => $this->user->date_employment?->format('d.m.Y'),
            'dateDismissal' => $this->user->date_dismissal?->format('d.m.Y'),
            'balance' => $this->user->balance,
            'curatorId' => $this->user->curator_id,
            'sipuniChannels' => implode("\n", $this->user->sipuni_channels ?? []),
            'sipuniName' => $this->user->sipuni_name,
            'sipuniShortNumber' => $this->user->sipuni_short_number,
            'curator' => $this->user->curator,
            'mailSetting' => UserMailSettingResources::make($this->user->mailSetting ?? new UserMailSetting()),
        ];
        return $data;
    }

}
