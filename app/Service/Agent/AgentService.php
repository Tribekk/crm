<?php

declare(strict_types=1);

namespace App\Service\Agent;

use App\Http\Dto\Agent\CriteriaDto;
use App\Http\Requests\Agent\CreateAgentRequest;
use App\Http\Requests\Agent\UpdateAgentRequest;
use App\Jobs\EntityFullData\OrganizationFullData;
use App\Models\Agent;
use App\Repository\Agent\AgentRepository;
use App\Repository\Entity\EntityRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

readonly class AgentService
{
    public function __construct(
        private AgentRepository  $repository,
        private EntityRepository $entityRepository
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
     * @param UpdateAgentRequest $request
     *
     * @return Agent
     */
    public function create(CreateAgentRequest $request): Agent
    {
        $entity = $this->entityRepository->create($request->toEntityDto());
        OrganizationFullData::dispatch($entity);
        $dto = $request->toAgentDto();
        $dto->entity_id = $entity->id;
        return $this->repository->create($dto);
    }

    /**
     * @param Agent              $agent
     * @param UpdateAgentRequest $request
     *
     * @return Agent
     */
    public function update(Agent $agent, UpdateAgentRequest $request): Agent
    {
        $this->entityRepository->update($agent->entity, $request->toEntityDto());
        OrganizationFullData::dispatch($agent->entity);
        return $this->repository->update($agent, $request->toAgentDto());
    }
}
