<?php

namespace App\Repository\Entity;

use App\Http\Dto\Entity\EntityDto;
use App\Models\Entity\Entity;
use App\Repository\BaseAbstract;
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
        $entity->contact_email = $dto->contactEmail;
        $entity->contact_phone = $dto->contactPhone;
        $entity->save();

        if ($dto->director) {
            (new EntityDirectorRepository())
                ->updateOrCreate($entity, $dto->director);
        }

        if ($dto->accountant) {
            (new EntityAccountantRepository())
                ->updateOrCreate($entity, $dto->accountant);
        }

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
        $entity->contact_email = $dto->contactEmail ?? $entity->contact_email;
        $entity->contact_phone = $dto->contactPhone ?? $entity->contact_phone;
        $entity->contact_site = $dto->contactSite ?? $entity->contact_phone;
        $entity->save();

        if ($dto->director) {
            (new EntityDirectorRepository())
                ->updateOrCreate($entity, $dto->director);
        }

        if ($dto->accountant) {
            (new EntityAccountantRepository())
                ->updateOrCreate($entity, $dto->accountant);
        }

        return $entity;
    }

    public function delete(Model $model): bool
    {
        $model->director->delete();
        return parent::delete($model);
    }
}
