<?php

namespace App\Repository\Entity;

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
        $person = new Person();
        $person->first_name = $dto->firstName;
        $person->last_name = $dto->lastName;
        $person->middle_name = $dto->middleName;
        $person->inn = $dto->inn;
        $person->save();

        $entityDirector = new EntityDirector();
        $entityDirector->entity_id = $entityId;
        $entityDirector->person_id = $person->id;
        $entityDirector->position = $dto->position;
        $entityDirector->power_document = $dto->powerDocument;
        $entityDirector->save();

        return $entityDirector;
    }

    public function update(EntityDirector $entityDirector, EntityDirectorDto $dto): EntityDirector
    {
        $entityDirector->position = $dto->position;
        $entityDirector->power_document = $dto->powerDocument;
        $entityDirector->save();

        $entityDirector->person->first_name = $dto->firstName;
        $entityDirector->person->last_name = $dto->lastName;
        $entityDirector->person->middle_name = $dto->middleName;
        $entityDirector->person->inn = $dto->inn;
        $entityDirector->person->save();

        return $entityDirector;
    }
}
