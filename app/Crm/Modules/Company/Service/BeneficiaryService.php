<?php

namespace App\Crm\Modules\Company\Service;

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
        return $entity;
    }
}
