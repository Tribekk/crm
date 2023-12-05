<?php


use App\Models\User;
use App\Models\AgentUser;
use App\Enums\AgentStatusEnum;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class CuratorService
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ManagerService
{
    /**
     * Поделиться агентами
     *
     * @param array $curators
     * @param array $sharedAgents
     */
    public function sharedAgents(array $curators, array $sharedAgents): void
    {
        $agents = AgentUser::query()->whereIn('id', $sharedAgents)->get();
        /** @var AgentUser $agent */
        foreach ($agents as $agent) {
            $currentCurators = $agent->additional_curators ?? [];
            $agent->additional_curators = array_unique(array_merge($currentCurators, $curators));
            $agent->save();
        }
    }

    /**
     * Отозвать права куратора к агенту
     *
     * @param int $curatorId
     * @param int $agentId
     */
    public function revokeRight(int $curatorId, int $agentId): void
    {
        /** @var AgentUser $agent */
        $agent = AgentUser::find($agentId);

        $currentCurators = $agent->additional_curators ?? [];
        if (($key = array_search($curatorId, $currentCurators)) !== false) {
            unset($currentCurators[$key]);
        }
        $agent->additional_curators = $currentCurators;
        $agent->save();
    }

    /**
     * Отозвать права куратора ко всем агентам поделившегося
     *
     * @param int $curatorId
     * @param int $generousCurator
     */
    public function revokeAllRight(int $curatorId, int $generousCurator): void
    {
        $agents = AgentUser::query()->where('curator_id', $generousCurator)->get();
        /** @var AgentUser $agent */
        foreach ($agents as $agent) {
            $currentCurators = $agent->additional_curators ?? [];
            if (($key = array_search($curatorId, $currentCurators)) !== false) {
                unset($currentCurators[$key]);
            }
            $agent->additional_curators = array_unique($currentCurators);
            $agent->save();
        }
    }

    /**
     * Получить список активных агентов куратора
     *
     * @param \App\Models\User|int $user
     *
     * @return \Illuminate\Support\Collection
     */
    public function getActiveAgents(User|int $user): Collection
    {
        if (is_int($user)) {
            $user = User::query()->find($user);
        }

        $query = $this->makeActiveAgentsQueryForUser($user);

        return $query->get();
    }

    /**
     * Поиск агента для указанного пользователя(куратора) по имени
     *
     * @param \App\Models\User $user
     * @param string           $partialName
     * @param null|int         $limit
     *
     * @return \Illuminate\Support\Collection
     */
    public function searchForActiveAgentForUserByName(User $user, string $partialName, int $limit = null): Collection
    {
        $query = $this->makeActiveAgentsQueryForUser($user);

        $query->join('entities', 'entities.id', '=', 'agent_users.entity_id')
            ->where('entities.short_name', 'ILIKE', "%$partialName%");

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Запрос для получения активных агентов для указанного пользователя(куратора)
     *
     * @param \App\Models\User $user
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function makeActiveAgentsQueryForUser(User $user): Builder
    {
        return AgentUser::query()
            ->select('agent_users.*')
            ->with(['user', 'entity'])
            ->when(!$user->hasRole('super-admin'), function (Builder $query) use ($user) {
                $query->where('curator_id', $user->id);
            })
            ->where('status', AgentStatusEnum::ACTIVE);
    }

}
