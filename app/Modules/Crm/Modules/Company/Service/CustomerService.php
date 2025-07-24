<?php

namespace App\Modules\Crm\Modules\Company\Service;

use App\Http\Dto\Entity\EntityDto;
use App\Models\Entity\Entity;
use App\Modules\Crm\Modules\Company\Dto\SaveCustomerDto;
use App\Repository\Address\AddressRepository;
use App\Repository\Entity\EntityDirectorRepository;

readonly class CustomerService
{
    /**
     * @param EntityDto $dto
     *
     * @return Entity
     */
    public function updateOrCreate(EntityDto $dto): Entity
    {
        $entity = $dto->id ? Entity::find($dto->id) : new Entity();
        $entity->full_name = $dto->fullName;
        $entity->short_name = $dto->fullName;
        $entity->inn = $dto->inn;
        $entity->kpp = $dto->kpp;
        $entity->ogrn = $dto->ogrn;

        $entity->address = $dto->address;
        if (!empty($dto->addressData)) {
            $address = (new AddressRepository())
                ->updateOrCreate($dto->addressData);
            $entity->address_id = $address->id;
        }

        $entity->contact_email = $dto->contactEmail;
        $entity->contact_phone = $dto->contactPhone;
        $entity->bank_bik = $dto->bankBik;
        $entity->bank_name = $dto->bankName;
        $entity->bank_account_number = $dto->bankAccountNumber;
        $entity->bank_correspondent_account = $dto->bankCorrespondentAccount;
        $entity->save();

        if ($entity->isUL() && $dto->director) {
            (new EntityDirectorRepository())
                ->updateOrCreate($entity, $dto->director);
        }

        return $entity;
    }
}
