<?php

declare(strict_types=1);

namespace App\Service\Agent;

use App\Enums\AgentActivityEnum;
use App\Enums\AgentStatusEnum;
use App\Helper\Helper;
use App\Models\User\AgentUser;
use App\Repository\Agent\DTO\UpdateAgent;
use Illuminate\Database\Eloquent\Builder;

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
     * @return null|AgentUser|Builder
     */
    public function getById(mixed $id): AgentUser|Builder|null
    {
        return AgentUser::with('curator')->where('id', '=', $id)->first();
    }

    /**
     * Создать агента
     *
     * @param array $data
     *
     * @return AgentUser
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
     * @param string      $id
     * @param UpdateAgent $data
     *
     * @return AgentUser
     */
    public function update(string $id, UpdateAgent $data): AgentUser
    {
        /** @var AgentUser $agent */
        $agent = AgentUser::find($id);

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
     * @param AgentUser $agent
     */
    public function toggleBlock(AgentUser $agent): void
    {
        $agent->user->is_blocked = !$agent->user->is_blocked;
        $agent->user->save();
    }

    /**
     * Обновить статус агента
     *
     * @param AgentUser       $agent
     * @param AgentStatusEnum $status
     */
    public function updateStatus(AgentUser $agent, AgentStatusEnum $status): void
    {
        $agent->status = $status;
        $agent->save();
    }

    /**
     * Обновить признак активности агента
     *
     * @param AgentUser         $agent
     * @param AgentActivityEnum $activity
     */
    public function updateActivity(AgentUser $agent, AgentActivityEnum $activity): void
    {
        $agent->activity = $activity;
        $agent->save();
    }
}
