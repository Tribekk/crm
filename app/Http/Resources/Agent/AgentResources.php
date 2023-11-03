<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Service\Agent\UserRateService;
use App\Http\Resources\User\UserResources;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Curator\CuratorResources;
use App\Http\Resources\User\UserWithRoleResources;

/**
 * Class AgentResources
 *
 * Информация о агенте
 *
 * @mixin \App\Models\AgentUser
 *
 * @package App\Http\Resources\Agent
 * @author  yzen.dev
 */
class AgentResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user->id,
            'inn' => $this->entity->inn,
            'kpp' => $this->entity->kpp,
            'logo' => $this->logo,
            'status' => $this->status,
            'activity' => $this->activity,
            'phone' => $this->user->phone,
            'shortName' => $this->entity->short_name,
            'fullName' => $this->entity->full_name,
            'address' => $this->entity->address,
            'bankBik' => $this->bank_bik,
            'bankName' => $this->bank_name,
            'accountNumber' => $this->account_number ,
            'bankAccountNumber' => $this->bank_account_number,
            'taxationSystem' => $this->taxation_system ,
            'fio' => $this->fio,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'middleName' => $this->middle_name,
            'position' => $this->position,
            'basedOn' => $this->based_on,
            'birthDate' => $this->user->birth_date,
            'comment' => $this->comment,
            'banks' => $this->banks,
            'products' => $this->products,
            'monthSum' => $this->month_sum,
            'site' => $this->site,
            'tags' => $this->tags,
            'priorityStatus' => $this->priority_status,
            'user' => UserResources::make($this->user),
            'curator' => CuratorResources::make($this->curator),
            'registrationDate' => $this->registration_date,
            'checkEcpWhenActSigning' => $this->check_ecp_when_act_signing,
        ];
    }

}
