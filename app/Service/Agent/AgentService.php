<?php

declare(strict_types=1);

namespace App\Service\Agent;

use App\Enums\AgentActivityEnum;
use App\Helpers\Helper;
use App\Models\AgentUser;
use App\Enums\AgentStatusEnum;
use Illuminate\Support\Collection;
use App\Enums\AgentPriorityStatusEnum;
use App\Repository\Agent\DTO\UpdateAgent;

/**
 * Class AgentService
 *
 * @package App\Service\Agent
 */
class AgentService
{
    /**
     * Получить Агента по ИД
     *
     * @param mixed $id
     *
     * @return null|AgentUser|\Illuminate\Database\Eloquent\Builder
     */
    public function getById(mixed $id): AgentUser|\Illuminate\Database\Eloquent\Builder|null
    {
        return AgentUser::with('curator')->where('id', '=', $id)->first();
    }
    
    /**
     * Создать агента
     *
     * @param array $data
     *
     * @return \App\Models\AgentUser
     */
    public function create(array $data): AgentUser
    {
        return AgentUser::create(
            array_merge(
                $data,
                [
                    'status' => AgentStatusEnum::NEW(),
                    'activity' => AgentActivityEnum::NEW(),
                ]
            )
        );
    }
    
    /**
     * @param int         $id
     * @param UpdateAgent $data
     *
     * @return AgentUser
     */
    public function update(int $id, UpdateAgent $data)
    {
        /** @var \App\Models\AgentUser $agent */
        $agent = AgentUser::find($id);
        
        $tags = [
            'tags' => $data->tags,
        ];
        $agent->update($tags);
        
        $newEntityData = [
            'inn' => $data->inn,
            'kpp' => $data->kpp,
            'short_name' => $data->shortName,
            'full_name' => $data->fullName,
            'address' => $data->address,
        ];
        $agent->entity->update(Helper::removeNullableValue($newEntityData));
        
        $fio = $data->lastName . ' ' . $data->firstName . ' ' . $data->middleName;
        $newAgentData = [
            'status' => $data->status,
            'bank_bik' => $data->bankBik,
            'bank_name' => $data->bankName,
            'account_number' => $data->accountNumber,
            'bank_account_number' => $data->bankAccountNumber,
            'taxation_system' => $data->taxationSystem,
            'fio' => $fio,
            'last_name' => $data->lastName,
            'first_name' => $data->firstName,
            'middle_name' => $data->middleName,
            'position' => $data->position,
            'based_on' => $data->basedOn,
            'comment' => $data->comment,
            'banks' => $data->banks,
            'products' => $data->products,
            'month_sum' => $data->monthSum,
            'site' => $data->site,
            'registration_date' => empty($data->registrationDate) ? null : $data->registrationDate,
        ];
        $agent->update($newAgentData);
        
        $newUserData = [
            'phone' => $data->phone,
            'birth_date' => $data->birthDate,
        ];
        $agent->user->update($newUserData);
        return $agent;
    }
    
    /**
     * Заблокировать/разблокировать агента
     *
     * @param \App\Models\AgentUser $agent
     */
    public function toggleBlock(AgentUser $agent): void
    {
        $agent->user->is_blocked = !$agent->user->is_blocked;
        $agent->user->save();
    }

    /**
     * Включить/выключить проверку ЭЦП при подписании актов
     *
     * @param \App\Models\AgentUser $agent
     */
    public function toggleCheckEcpWhenActSigning(AgentUser $agent): void
    {
        $agent->check_ecp_when_act_signing = !$agent->check_ecp_when_act_signing;
        $agent->save();
    }
    
    /**
     * Обновить статус агента
     *
     * @param \App\Models\AgentUser      $agent
     * @param \App\Enums\AgentStatusEnum $status
     */
    public function updateStatus(AgentUser $agent, AgentStatusEnum $status): void
    {
        $agent->status = $status;
        $agent->save();
    }
    
    /**
     * Обновить признак активности агента
     *
     * @param \App\Models\AgentUser      $agent
     * @param \App\Enums\AgentActivityEnum $activity
     */
    public function updateActivity(AgentUser $agent, AgentActivityEnum $activity): void
    {
        $agent->activity = $activity;
        $agent->save();
    }
    
    /**
     * Обновить статус агента
     *
     * @param \App\Models\AgentUser              $agent
     * @param \App\Enums\AgentPriorityStatusEnum $status
     */
    public function updatePriorityStatus(AgentUser $agent, AgentPriorityStatusEnum $status): void
    {
        $agent->priority_status = $status;
        $agent->save();
    }
    
    /**
     * Получаем признаки агента
     *
     * @param mixed $agentId
     *
     * @return array
     */
    public function getAgentTags(mixed $agentId): array
    {
        return AgentUser::query()
            ->select('tags')
            ->where('id', '=', $agentId)
            ->first()
            ->toArray();
    }
    
    
    /**
     * Получить список заявок агента, в которых он является
     * - родительским агентом для суб, пользователя
     * - агентом, пригласившим реферального клиента, создавшего заявку
     * - агентом, создавшим заявку
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return \Illuminate\Support\Collection
     */
    public function getRelatedBids(AgentUser $agent) : Collection
    {
        return $agent->referralBids()
            ->merge($agent->bids);
    }
}
