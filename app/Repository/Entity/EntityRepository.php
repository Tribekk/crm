<?php

namespace App\Repository\Entity;

use App\Enums\PersonTypeEnum;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityPerson;
use App\Models\Entity\Person;
use App\Repository\BaseAbstract;
use App\Repository\Entity\Dto\EntityDto;
use Illuminate\Database\Eloquent\Model;

class EntityRepository extends BaseAbstract
{
    public function __construct(Entity $entity)
    {
        parent::__construct($entity);
    }

    public function create(EntityDto $dto): Entity
    {
        $entity = new Entity();

        $entity->inn = $dto->inn;
        $entity->kpp = $dto->kpp;
        $entity->ogrn = $dto->ogrn;
        $entity->full_name = $dto->fullName;
        $entity->short_name = $dto->shortName;
        $entity->bank_name = $dto->bankName;
        $entity->bank_bik = $dto->bankBik;
        $entity->bank_account_number = $dto->bankAccountNumber;
        $entity->bank_correspondent_account = $dto->bankCorrespondentAccount;
        $entity->address = $dto->address;
        $entity->save();

        $director = new Person();
        $director->type = PersonTypeEnum::DIRECTOR();
        $director->first_name = $dto->director->firstName;
        $director->last_name = $dto->director->lastName;
        $director->middle_name = $dto->director->middleName;
        $director->inn = $dto->director->inn;
        $director->position = $dto->director->position;
        $director->power_document = [
            'name' => $dto->director->powerDocumentName
        ];
        $director->save();

        $entityPerson = new EntityPerson();
        $entityPerson->entity_id = $entity->id;
        $entityPerson->person_id = $director->id;
        $entityPerson->save();

        return $entity;
    }

    public function update(Entity $entity, EntityDto $dto): Entity
    {
        $entity->inn = $dto->inn ?? $entity->inn;
        $entity->kpp = $dto->kpp ?? $entity->kpp;
        $entity->ogrn = $dto->ogrn ?? $entity->ogrn;
        $entity->full_name = $dto->fullName ?? $entity->full_name;
        $entity->short_name = $dto->shortName ?? $entity->short_name;
        $entity->bank_name = $dto->bankName ?? $entity->bank_name;
        $entity->bank_bik = $dto->bankBik ?? $entity->bank_bik;
        $entity->bank_account_number = $dto->bankAccountNumber ?? $entity->bank_account_number;
        $entity->bank_correspondent_account = $dto->bankCorrespondentAccount ?? $entity->bank_correspondent_account;
        $entity->address = $dto->address ?? $entity->address;
        $entity->save();

        $director = $entity->director;
        $director->first_name = $dto->director->firstName ?? $director->first_name;
        $director->last_name = $dto->director->lastName ?? $director->last_name;
        $director->middle_name = $dto->director->middleName ?? $director->middle_name;
        $director->inn = $dto->director->inn ?? $director->inn;
        $director->position = $dto->director->position ?? $director->position;
        $director->power_document = [
            'name' => $dto->director->powerDocumentName ?? $director->power_document->name
        ];
        $director->save();
        return $entity;
    }

    public function delete(Model $model): void
    {
        $model->director->delete();
        parent::delete($model);
    }
}
