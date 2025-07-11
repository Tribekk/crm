<?php

namespace App\Repository\Entity;

use App\Enums\FounderTypeEnum;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityDirector;
use App\Models\Person;

class EntityDirectorRepository
{
    public function updateOrCreate(Entity $entity, EntityDirectorDto $dto): EntityDirector
    {
        return $entity->director ? $this->update($entity->director, $dto) : $this->create($dto, $entity->id);
    }

    public function create(EntityDirectorDto $dto, string $entityId): EntityDirector
    {

        $entityDirector = new EntityDirector();
        $entityDirector->entity_id = $entityId;
        $entityDirector->position = $dto->position;
        $entityDirector->power_document = $dto->powerDocument;

        if ($dto->type === FounderTypeEnum::PERSON) {
            $person = new Person();
            $person->first_name = $dto->person->firstName;
            $person->last_name = $dto->person->lastName;
            $person->middle_name = $dto->person->middleName;
            $person->save();
            $entityDirector->directorable_type = Person::class;
            $entityDirector->directorable_id = $person->id;
        } else {
            $company = new Entity();
            $company->full_name = $dto->company->fullName;
            $company->inn = $dto->company->inn;
            $company->save();
            $entityDirector->directorable_type = Entity::class;
            $entityDirector->directorable_id = $company->id;
        }

        $entityDirector->save();
        return $entityDirector;
    }

    public function update(EntityDirector $entityDirector, EntityDirectorDto $dto): EntityDirector
    {
        $entityDirector->position = $dto->position;
        $entityDirector->power_document = $dto->powerDocument;
        $entityDirector->save();

        if ($dto->type === FounderTypeEnum::PERSON) {
            $person = $entityDirector->person();
            $person->first_name = $dto->person->firstName;
            $person->last_name = $dto->person->lastName;
            $person->middle_name = $dto->person->middleName;
            $person->save();
        } else {
            $company = $entityDirector->company();
            $company->full_name = $dto->company->fullName;
            $company->inn = $dto->company->inn;
        }

        return $entityDirector;
    }
}
