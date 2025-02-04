<?php

namespace App\Crm\Modules\Company\Service;

use App\Crm\Modules\Company\Dto\SaveCustomerDto;
use App\Enums\PersonTypeEnum;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityPerson;
use App\Models\Entity\Person;

readonly class CustomerService
{
    /**
     * @param SaveCustomerDto $dto
     *
     * @return Entity
     */
    public function updateOrCreate(SaveCustomerDto $dto): Entity
    {
        $entity = $dto->entityId ? Entity::find($dto->entityId) : new Entity();
        $entity->full_name = $dto->fullName;
        $entity->short_name = $dto->fullName;
        $entity->inn = $dto->inn;
        $entity->kpp = $dto->kpp;
        $entity->ogrn = $dto->ogrn;
        $entity->contact_email = $dto->contactEmail;
        $entity->contact_phone = $dto->contactPhone;
        $entity->bank_bik = $dto->bankBik;
        $entity->bank_name = $dto->bankName;
        $entity->bank_account_number = $dto->bankAccountNumber;
        $entity->bank_correspondent_account = $dto->bankCorrespondentAccount;
        $entity->save();

        $director = $entity->director;
        if (!$director) {
            $director = new Person();
            $director->type = PersonTypeEnum::DIRECTOR();
        }

        $director->first_name = $dto->director->firstName ?? null;
        $director->last_name = $dto->director->lastName ?? null;
        $director->middle_name = $dto->director->middleName ?? null;
        $director->position = $dto->director->position ?? null;
        $director->power_document = $dto->director->powerDocument ?? null;
        $director->save();

        if ($director->wasRecentlyCreated) {
            $entityPerson = new EntityPerson();
            $entityPerson->entity_id = $entity->id;
            $entityPerson->person_id = $director->id;
            $entityPerson->save();
        }

        return $entity;
    }
}
