<?php

declare(strict_types=1);

namespace App\Service\Organization;

use App\Http\Requests\Organization\CreateOrganizationRequest;
use App\Http\Requests\Organization\UpdateOrganizationRequest;
use App\Jobs\EntityFullData\OrganizationFullData;
use App\Models\Organization;
use App\Repository\Entity\EntityRepository;
use App\Repository\Organization\OrganizationRepository;
use Illuminate\Support\Collection;

readonly class OrganizationService
{
    public function __construct(
        private OrganizationRepository $repository,
        private EntityRepository       $entityRepository
    )
    {
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * @param CreateOrganizationRequest $request
     *
     * @return Organization
     */
    public function create(CreateOrganizationRequest $request): Organization
    {
        $entity = $this->entityRepository->create($request->toEntityDto());
        OrganizationFullData::dispatch($entity);
        $dto = $request->toOrganizationDto();
        $dto->entityId = $entity->id;
        return $this->repository->create($dto);
    }

    /**
     * @param Organization              $organization
     * @param UpdateOrganizationRequest $request
     *
     * @return Organization
     */
    public function update(Organization $organization, UpdateOrganizationRequest $request): Organization
    {
        $this->entityRepository->update($organization->entity, $request->toEntityDto());
        OrganizationFullData::dispatch($organization->entity);
        return $this->repository->update($organization, $request->toOrganizationDto());
    }

    /**
     * @param Organization $organization
     *
     * @return void
     */
    public function delete(Organization $organization): void
    {
        $this->repository->delete($organization);
        $this->entityRepository->delete($organization->entity);
    }
}
