<?php

namespace App\Repository\Agent;

use DateTime;
use DateTimeZone;
use App\Models\Bid;
use App\Models\User;
use App\Models\AgentUser;
use App\Models\AgentSubUser;
use App\Repository\BaseAbstract;

class AgentRepository extends BaseAbstract
{
    /**
     * AgentRepository constructor.
     *
     * @param null|\App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent = null)
    {
        if (!$agent) {
            $agent = new AgentUser();
        }
        parent::__construct($agent);
    }
    
    /**
     * @param int $userId
     *
     * @return array[]
     * @throws \Exception
     */
    public function getAgentInfoByUserId(int $userId): array
    {
        /** @var User $user */
        $user = User::query()
            ->withTrashed()
            ->select(['fio', 'email', 'type', 'timezone'])
            ->where('id', $userId)
            ->first();
    
        # Если суб-агент ищем user_id агента, чтобы получить данные по куратору
        if ($user->type === 'sub_agent') {
            /** @var AgentSubUser $subUser */
            $subUser = AgentSubUser::query()->where('user_id', $userId)->first();
            $agent = $subUser->parentAgent;
        } else {
            /** @var AgentUser $agent */
            $agent = $this->query->where('user_id', $userId)->first();
        }
        
        
        return [
            'agent' => [
                'fio' => !empty(trim($agent->fio ?? '')) ? $agent->fio : $user->fio,
                'email' => $user->email,
                'comment' => $agent->comment,
                'timezone' => $user->timezone ? (new DateTime(timezone: new DateTimeZone($user->timezone)))->format('P') : null,
            ],
            'curator' => [
                'fio' => $agent->curator->fio ?? null
            ]
        ];
    }
}
