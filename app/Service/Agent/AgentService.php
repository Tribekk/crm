<?php

declare(strict_types=1);

namespace App\Service\Agent;

use App\Enums\PartnerTypeEnum;
use App\Http\Dto\Agent\CriteriaDto;
use App\Http\Requests\Agent\CreateAgentRequest;
use App\Http\Requests\Agent\UpdateAgentRequest;
use App\Jobs\EntityFullData\OrganizationFullData;
use App\Models\Agent;
use App\Models\Entity\Entity;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use App\Repository\Agent\AgentRepository;
use App\Repository\Contact\ContactRepository;
use App\Repository\Entity\EntityRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

readonly class AgentService
{
    public function __construct(
        private AgentRepository  $repository,
        private EntityRepository $entityRepository,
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
        if ($agentDto->type === PartnerTypeEnum::ORG) {
            $entity = $this->entityRepository->create($request->toEntityDto());
            $agentDto->entity_id = $entity->id;
            OrganizationFullData::dispatch($entity);
        }
        $agent = $this->repository->create($agentDto);
        $agent->managers()->sync($agentDto->managers);
        $this->contactRepository->sync(
            Agent::class,
            $agent->id,
            $request->toContactDtoCollection(),
            $user
        );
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
        if ($agentDto->type === PartnerTypeEnum::ORG) {
            $entity = $this->entityRepository->update($agent->entity ?? new Entity(), $request->toEntityDto());
            $agentDto->entity_id = $entity->id;
            OrganizationFullData::dispatch($entity);
        } elseif ($agent->entity) {
            $agent->entity->delete();
            $agentDto->entity_id = null;
        }
        $agent = $this->repository->update($agent, $agentDto);
        $agent->managers()->sync($agentDto->managers);
        $this->contactRepository->sync(
            Agent::class,
            $agent->id,
            $request->toContactDtoCollection(),
            $user
        );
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
}
