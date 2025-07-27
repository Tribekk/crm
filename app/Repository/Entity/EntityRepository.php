<?php

namespace App\Repository\Entity;

use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Models\Entity\Entity;
use App\Repository\Address\AddressRepository;
use App\Repository\BaseAbstract;
use App\Source\Dadata\DadataSource;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class EntityRepository extends BaseAbstract
{
    public function __construct(Entity $entity)
    {
        parent::__construct($entity);
    }

    public function updateOrCreate(EntityDto $dto): Entity
    {
        if ($dto->id && $entity = Entity::find($dto->id)) {
            return $this->update($entity, $dto);
        }
        $entity = Entity::where('inn', $dto->inn)->where('ogrn', $dto->ogrn)->first();
        return $entity ? $this->update($entity, $dto) : $this->create($dto);
    }

    public function create(EntityDto $dto): Entity
    {
        $entity = new Entity();
        return $this->update($entity, $dto);
    }

    public function update(Entity $entity, EntityDto $dto): Entity
    {
        $entity->inn = $dto->inn ?? $entity->inn;
        $entity->kpp = $dto->kpp ?? $entity->kpp;
        $entity->ogrn = $dto->ogrn ?? $entity->ogrn;
        $entity->full_name = $dto->fullName ?? $entity->full_name;
        $entity->short_name = $dto->shortName ?? $entity->short_name;
        $entity->registration_date = ($dto->registrationDate ?? $entity->registration_date)
            ? Carbon::parse($dto->registrationDate ?? $entity->registration_date)
            : null;
        $entity->bank_name = $dto->bankName ?? $entity->bank_name;
        $entity->bank_bik = $dto->bankBik ?? $entity->bank_bik;
        $entity->bank_account_number = $dto->bankAccountNumber ?? $entity->bank_account_number;
        $entity->bank_correspondent_account = $dto->bankCorrespondentAccount ?? $entity->bank_correspondent_account;

        if (trim($dto->address) !== trim($entity->address)) {
            $entity->address = $dto->address;
            $addressDto = (new DadataSource())->address($entity->address);
            $addressDto->id = $entity->address_id;
            $address = (new AddressRepository())->updateOrCreate($addressDto);
            if (empty($entity->address_id)) {
                $entity->address_id = $address->id;
            }
        }

        $entity->contact_email = $dto->contactEmail ?? $entity->contact_email;
        $entity->contact_phone = $dto->contactPhone ?? $entity->contact_phone;
        $entity->save();

        if ($entity->isUL() && $dto->director) {
            (new EntityDirectorRepository())
                ->updateOrCreate($entity, $dto->director);
        }

        if ($dto->accountant) {
            (new EntityAccountantRepository())
                ->updateOrCreate($entity, $dto->accountant);
        }

        if ($dto->founders->isNotEmpty()) {
            /** @var EntityFounderDto $founder */
            foreach ($dto->founders as $founder) {
                (new EntityFounderRepository())
                    ->updateOrCreate($entity, $founder);
            }
        }
        return $entity;
    }

    public function delete(Model $model): bool
    {
        $model->director->delete();
        return parent::delete($model);
    }
}
