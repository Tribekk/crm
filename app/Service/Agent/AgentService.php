<?php

declare(strict_types=1);

namespace App\Service\Agent;

use App\Enums\PartnerTypeEnum;
use App\Helper\Helper;
use App\Http\Dto\Agent\CriteriaDto;
use App\Http\Requests\Agent\CreateAgentRequest;
use App\Http\Requests\Agent\UpdateAgentRequest;
use App\Jobs\EntityFullData\OrganizationFullData;
use App\Models\Agent;
use App\Models\AgentEntity;
use App\Models\Entity\Entity;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use App\Repository\Agent\AgentRepository;
use App\Repository\Contact\ContactRepository;
use App\Repository\Entity\EntityRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

readonly class AgentService
{
    public function __construct(
        private AgentRepository   $repository,
        private EntityRepository  $entityRepository,
        private ContactRepository $contactRepository,
        private DealRepository    $dealRepository
    )
    {
    }

    /**
     * @param CriteriaDto $criteriaDto
     *
     * @return Collection|LengthAwarePaginator
     */
    public function list(CriteriaDto $criteriaDto): Collection|LengthAwarePaginator
    {
        return $this->repository->allByCriteria($criteriaDto);
    }

    /**
     *
     * @return Collection
     */
    public function entitiesList(): Collection
    {
        return $this->repository->allEntities();
    }

    /**
     * @param Agent $agent
     *
     * @return Collection
     */
    public function getDeals(Agent $agent): Collection
    {
        return $this->dealRepository->getByAgent($agent->id);
    }

    /**
     * @param Agent $agent
     *
     * @return array
     */
    public function getDealStatistics(Agent $agent): array
    {
        $deals = $this->dealRepository->getPaidByAgent($agent->id);
        $sum = $deals->sum(function (CrmDeal $deal) {
            return $deal->exec_sum + $deal->credit_sum;
        });
        $budgetCompanySum = $deals->sum(function (CrmDeal $deal) {
            return $deal->commission->budget_company;
        });
        return [
            'count' => $deals->count(),
            'sum' => $sum,
            'budgetCompanySum' => $budgetCompanySum,
            'conversion' => round(($budgetCompanySum / $sum) * 100, 2),
        ];
    }

    /**
     * @param UpdateAgentRequest $request
     * @param User               $user
     *
     * @return Agent
     */
    public function create(CreateAgentRequest $request, User $user): Agent
    {
        $agentDto = $request->toAgentDto();
        $agent = $this->repository->create($agentDto);
        $agent->managers()->sync($agentDto->managers);
        $this->contactRepository->sync(
            Agent::class,
            $agent->id,
            $request->toContactDtoCollection(),
            $user
        );
        if ($agentDto->type === PartnerTypeEnum::ORG) {
            $this->entitySync($agent, $agentDto->entities);
        }
        $this->checkAgentName($agent);
        return $agent;
    }

    /**
     * @param Agent              $agent
     * @param UpdateAgentRequest $request
     * @param User               $user
     *
     * @return Agent
     */
    public function update(Agent $agent, UpdateAgentRequest $request, User $user): Agent
    {
        $agentDto = $request->toAgentDto();
        $agent = $this->repository->update($agent, $agentDto);
        $agent->managers()->sync($agentDto->managers);

        $this->contactRepository->sync(
            Agent::class,
            $agent->id,
            $request->toContactDtoCollection(),
            $user
        );
        if ($agentDto->type === PartnerTypeEnum::ORG) {
            $this->entitySync($agent, $agentDto->entities);
        }

        $this->checkAgentName($agent);
        return $agent;
    }

    /**
     * @param Agent $agent
     *
     * @return void
     */
    public function delete(Agent $agent): void
    {
        $this->repository->delete($agent);
    }

    private function entitySync(Agent $agent, array $entities = []): void
    {
        foreach ($entities as $entityDto) {
            if (empty($entityDto->id) && $entityDto->removable) {
                continue;
            }
            if ($entityDto->removable) {
                AgentEntity::where('agent_id', $agent->id)
                    ->where('entity_id', $entityDto->id)
                    ->delete();
                Entity::find($entityDto->id)->delete();
                continue;
            }
            if (empty($entityDto->id)) {
                $entity = $this->entityRepository->create($entityDto);
                OrganizationFullData::dispatch($entity);
                AgentEntity::create([
                    'agent_id' => $agent->id,
                    'entity_id' => $entity->id,
                ]);
                continue;
            }
            $this->entityRepository->updateOrCreate($entityDto);
        }
        $agent->refresh();
    }

    /**
     * @param Agent $agent
     *
     * @return void
     */
    private function checkAgentName(Agent $agent): void
    {
        if (!empty($agent->name)) {
            return;
        }
        $agent->name = !empty($agent->entities)
            ? $agent->entities->filter(fn(Entity $entity) => !empty($entity->short_name))->first()->short_name
            : Helper::uniteFio($agent->first_name, $agent->last_name, $agent->middle_name);
        $agent->save();
    }
}
