<?php

namespace App\Repository\Address;

use App\Enums\FounderTypeEnum;
use App\Http\Dto\Address\AddressDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Models\Address;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityDirector;
use App\Models\Person;

class AddressRepository
{
    public function updateOrCreate(AddressDto $dto): Address
    {
        $address = $dto->id ? Address::find($dto->id) : new Address();
        if (!$address) {
            $address = new Address();
        }
        $address->region = $dto->region;
        $address->postcode = $dto->postcode;
        $address->district = $dto->district;
        $address->city = $dto->city;
        $address->street = $dto->street;
        $address->building = $dto->building;
        $address->frame = $dto->frame;
        $address->room = $dto->room;
        $address->save();
        return $address;
    }
}
