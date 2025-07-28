<?php

namespace App\Modules\Crm\Modules\Company\Service;

use App\Http\Dto\Entity\EntityDto;
use App\Models\Entity\Entity;
use App\Repository\Address\AddressRepository;
use App\Repository\Entity\EntityDirectorRepository;
use App\Source\Dadata\DadataSource;
use GuzzleHttp\Exception\GuzzleException;

readonly class CustomerService
{
    /**
     * @param EntityDto $dto
     *
     * @return Entity
     * @throws GuzzleException
     */
    public function updateOrCreate(EntityDto $dto): Entity
    {
        $entity = $dto->id ? Entity::find($dto->id) : new Entity();
        $entity->full_name = $dto->fullName;
        $entity->short_name = $dto->fullName;
        $entity->inn = $dto->inn;
        $entity->kpp = $dto->kpp;
        $entity->ogrn = $dto->ogrn;

        if (trim($dto->address) !== trim($entity->address)) {
            $entity->address = $dto->address;
            $addressDto = (new DadataSource())->address($entity->address);
            $addressDto->id = $entity->address_id;
            $address = (new AddressRepository())->updateOrCreate($addressDto);
            if (empty($entity->address_id)) {
                $entity->address_id = $address->id;
            }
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
