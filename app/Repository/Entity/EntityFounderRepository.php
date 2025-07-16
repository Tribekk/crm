<?php

namespace App\Repository\Entity;

use App\Enums\FounderTypeEnum;
use App\Enums\PersonDocumentTypeEnum;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityFounder;
use App\Models\Person;

class EntityFounderRepository
{
    public function updateOrCreate(Entity $entity, EntityFounderDto $dto): EntityFounder|null
    {
        /** @var EntityFounder $founder */
        $founder = $entity->founders->filter(function (EntityFounder $entityFounder) use ($dto) {
            return $entityFounder->type === $dto->type;
        })->first(function (EntityFounder $entityFounder) use ($dto) {
            return ($entityFounder->person() && $entityFounder->person()->inn === $dto->person->inn)
                || ($entityFounder->company() && $entityFounder->company()->inn === $dto->company->inn);
        });
        return $founder ? $this->update($founder, $dto) : $this->create($dto, $entity->id);
    }

    public function create(EntityFounderDto $dto, string $entityId): EntityFounder|null
    {
        if ($dto->removable) {
            return null;
        }

        $entityFounder = new EntityFounder();
        $entityFounder->entity_id = $entityId;
        $entityFounder->share = $dto->share ?? 0.0;
        $entityFounder->type = $dto->type;

        if ($dto->type === FounderTypeEnum::PERSON) {
            $person = new Person();
            $person->first_name = $dto->person->firstName;
            $person->last_name = $dto->person->lastName;
            $person->middle_name = $dto->person->middleName;
            $person->inn = $dto->person->inn;
            $person->document_type = $dto->person->documentType ?? PersonDocumentTypeEnum::PASSPORT;
            $person->document_series = $dto->person->documentSeries;
            $person->document_number = $dto->person->documentNumber;
            $person->document_date = $dto->person->documentDate;
            $person->document_code = $dto->person->documentCode;
            $person->document_issued = $dto->person->documentIssued;
            $person->birth_date = $dto->person->birthDate;
            $person->save();
            $entityFounder->founderable_type = Person::class;
            $entityFounder->founderable_id = $person->id;
        } else {
            $company = new Entity();
            $company->full_name = $dto->company->fullName;
            $company->inn = $dto->company->inn;
            $company->region_code = $dto->company->regionCode;
            $company->oksm = $dto->company->oksm;
            $company->country = $dto->company->country;
            $company->address = $dto->company->address;
            $company->registration_code = $dto->company->registrationCode;
            $company->registration_agency = $dto->company->registrationAgency;
            $company->save();
            $entityFounder->founderable_type = Entity::class;
            $entityFounder->founderable_id = $company->id;
        }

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

        if ($dto->type === FounderTypeEnum::PERSON) {
            $person = $entityFounder->person();
            $person->first_name = $dto->person->firstName;
            $person->last_name = $dto->person->lastName;
            $person->middle_name = $dto->person->middleName;
            $person->inn = $dto->person->inn;
            $person->document_type = $dto->person->documentType ?? PersonDocumentTypeEnum::PASSPORT;
            $person->document_series = $dto->person->documentSeries;
            $person->document_number = $dto->person->documentNumber;
            $person->document_date = $dto->person->documentDate;
            $person->document_code = $dto->person->documentCode;
            $person->document_issued = $dto->person->documentIssued;
            $person->birth_date = $dto->person->birthDate;
            $person->save();
        } else {
            $company = $entityFounder->company();
            $company->full_name = $dto->company->fullName;
            $company->inn = $dto->company->inn;
            $company->region_code = $dto->company->regionCode;
            $company->oksm = $dto->company->oksm;
            $company->country = $dto->company->country;
            $company->address = $dto->company->address;
            $company->registration_code = $dto->company->registrationCode;
            $company->registration_agency = $dto->company->registrationAgency;
            $company->save();
        }

        return $entityFounder;
    }

    public function delete(EntityFounder $entityFounder): void
    {
        $entityFounder->is_deleted = true;
        $entityFounder->save();
    }
}
