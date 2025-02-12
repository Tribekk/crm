<?php

namespace App\Crm\Modules\Company\Service;

use App\Crm\Modules\Company\Dto\SaveBeneficiaryDto;
use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Entity\Entity;
use Exception;

readonly class BeneficiaryService
{
    /**
     * @param SaveBeneficiaryDto $dto
     *
     * @return Entity
     */
    public function create(SaveBeneficiaryDto $dto): Entity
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
