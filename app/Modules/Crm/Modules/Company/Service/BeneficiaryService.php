<?php

namespace App\Modules\Crm\Modules\Company\Service;

use App\Http\Dto\Entity\EntityDto;
use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Entity\Entity;
use App\Modules\Crm\Modules\Company\Dto\SaveBeneficiaryDto;

readonly class BeneficiaryService
{
    /**
     * @param EntityDto $dto
     *
     * @return Entity
     */
    public function create(EntityDto $dto): Entity
    {
        $entity = new Entity();
        $entity->inn = $dto->inn;
        $entity->ogrn = $dto->ogrn;
        $entity->kpp = $dto->kpp;
        $entity->full_name = $dto->fullName;
        $entity->save();
        CrmCompanyFullData::dispatch($entity);
        return $entity;
    }
}
