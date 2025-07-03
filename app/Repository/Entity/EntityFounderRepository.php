<?php

namespace App\Repository\Entity;

use App\Http\Dto\Entity\EntityFounderDto;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityFounder;
use App\Models\Person;

class EntityFounderRepository
{
    public function updateOrCreate(Entity $entity, EntityFounderDto $dto): EntityFounder|null
    {
        /** @var EntityFounder $founder */
        $founder = $entity->founders->first(function (EntityFounder $entityFounder) use ($dto) {
            return $entityFounder->person->inn === $dto->inn;
        });
        return $founder ? $this->update($founder, $dto) : $this->create($dto, $entity->id);
    }

    public function create(EntityFounderDto $dto, string $entityId): EntityFounder|null
    {
        if ($dto->removable) {
            return null;
        }
        $person = new Person();
        $person->citizenship = $dto->country;
        $person->first_name = $dto->firstName;
        $person->last_name = $dto->lastName;
        $person->middle_name = $dto->middleName;
        $person->inn = $dto->inn;
        $person->document_type = $dto->documentType;
        $person->document_series = $dto->documentSeries;
        $person->document_number = $dto->documentNumber;
        $person->document_date = $dto->documentDate;
        $person->document_code = $dto->documentCode;
        $person->document_issued = $dto->documentIssued;
        $person->save();

        $entityFounder = new EntityFounder();
        $entityFounder->entity_id = $entityId;
        $entityFounder->person_id = $person->id;
        $entityFounder->share = $dto->share ?? 0.0;
        $entityFounder->save();

        return $entityFounder;
    }

    public function update(EntityFounder $entityFounder, EntityFounderDto $dto): EntityFounder|null
    {
        if ($dto->removable) {
            $this->delete($entityFounder);
            return null;
        }
        $entityFounder->share = $dto->share ?? 0.0;
        $entityFounder->save();

        $entityFounder->person->citizenship = $dto->country;
        $entityFounder->person->first_name = $dto->firstName;
        $entityFounder->person->last_name = $dto->lastName;
        $entityFounder->person->middle_name = $dto->middleName;
        $entityFounder->person->inn = $dto->inn;
        $entityFounder->person->document_type = $dto->documentType;
        $entityFounder->person->document_series = $dto->documentSeries;
        $entityFounder->person->document_number = $dto->documentNumber;
        $entityFounder->person->document_date = !empty($dto->documentDate) ? $dto->documentDate : null;
        $entityFounder->person->document_code = $dto->documentCode;
        $entityFounder->person->document_issued = $dto->documentIssued;
        $entityFounder->person->save();

        return $entityFounder;
    }

    public function delete(EntityFounder $entityFounder): void
    {
        $entityFounder->is_deleted = true;
        $entityFounder->save();
    }
}
