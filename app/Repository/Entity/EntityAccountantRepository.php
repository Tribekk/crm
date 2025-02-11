<?php

namespace App\Repository\Entity;

use App\Http\Dto\Entity\EntityAccountantDto;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityAccountant;
use App\Models\Person;

class EntityAccountantRepository
{
    public function updateOrCreate(Entity $entity, EntityAccountantDto $dto): EntityAccountant
    {
        return $entity->accountant ? $this->update($entity->accountant, $dto) : $this->create($dto, $entity->id);
    }

    public function create(EntityAccountantDto $dto, string $entityId): EntityAccountant
    {
        $person = new Person();
        $person->first_name = $dto->firstName;
        $person->last_name = $dto->lastName;
        $person->middle_name = $dto->middleName;
        $person->save();

        $entityAccountant = new EntityAccountant();
        $entityAccountant->entity_id = $entityId;
        $entityAccountant->person_id = $person->id;
        $entityAccountant->position = $dto->position;
        $entityAccountant->save();

        return $entityAccountant;
    }

    public function update(EntityAccountant $entityAccountant, EntityAccountantDto $dto): EntityAccountant
    {
        $entityAccountant->position = $dto->position;
        $entityAccountant->save();

        $entityAccountant->person->first_name = $dto->firstName;
        $entityAccountant->person->last_name = $dto->lastName;
        $entityAccountant->person->middle_name = $dto->middleName;
        $entityAccountant->person->save();

        return $entityAccountant;
    }
}
