<?php

declare(strict_types=1);

namespace App\Service\Entity;

use App\Http\Dto\Entity\CreateEntityDto;
use App\Models\Entity\Entity;

class EntityService
{
    /**
     * Создать Клиента
     *
     * @param CreateEntityDto $data
     *
     * @return Entity
     */
    public function create(CreateEntityDto $data): Entity
    {
        $entity = new Entity();
        $entity->inn = $data->inn ?? null;
        $entity->kpp = $data->kpp ?? null;
        $entity->ogrn = $data->ogrn ?? null;
        $entity->full_name = $data->fullName ?? null;
        $entity->contact_phone = $data->phone ?? null;
        $entity->short_name = $data->shortName ?? null;
        $entity->region_code = isset($data->regionCode) ? (int)$data->regionCode : null;
        $entity->save();
        return $entity;
    }
}
