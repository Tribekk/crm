<?php

namespace App\Crm\Modules\Company\Service;

use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Entity\Entity;
use Exception;

readonly class BeneficiaryService
{
    /**
     * @param string $inn
     *
     * @return Entity
     * @throws Exception
     */
    public function create(string $inn): Entity
    {
        $entity = new Entity();
        $entity->inn = $inn;
        $entity->save();
        CrmCompanyFullData::dispatch($entity);
        return $entity;
    }
}
