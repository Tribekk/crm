<?php

namespace App\Crm\Modules\Base\Repository;

use App\Crm\Modules\Base\Dto\SaveEntityDto;
use App\Models\Entity\Entity;

class EntityRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return Entity::class;
    }

    public function create(SaveEntityDto $dto): Entity
    {
        /** @var Entity $model */
        $model = $this->performCreate($dto);

        return $model;
    }
}
