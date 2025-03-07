<?php

namespace App\Modules\Crm\Modules\Base\Repository;

use App\Models\Entity\Entity;
use App\Modules\Crm\Modules\Base\Dto\SaveEntityDto;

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
