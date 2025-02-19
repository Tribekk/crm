<?php

namespace App\Repository\Organization;

use App\Models\Organization;
use App\Repository\BaseAbstract;
use App\Repository\Organization\Dto\OrganizationDto;
use Illuminate\Support\Collection;

class OrganizationRepository extends BaseAbstract
{
    public function __construct(Organization $organization)
    {
        parent::__construct($organization);
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function create(OrganizationDto $dto): Organization
    {
        $organization = new Organization();

        $organization->title = $dto->title;
        $organization->entity_id = $dto->entityId;
        $organization->inn = $organization->entity->inn;
        $organization->ogrn = $organization->entity->ogrn;
        $organization->vat = $dto->vat;
        $organization->profile_types = $dto->profileTypes;
        $organization->save();

        return $organization;
    }

    public function update(Organization $organization, OrganizationDto $dto): Organization
    {
        $organization->title = $dto->title ?? $organization->title;
        $organization->inn = $organization->entity->inn ?? $organization->inn;
        $organization->ogrn = $organization->entity->ogrn ?? $organization->ogrn;
        $organization->vat = $dto->vat;
        $organization->profile_types = $dto->profileTypes;
        $organization->save();
        return $organization;
    }
}
