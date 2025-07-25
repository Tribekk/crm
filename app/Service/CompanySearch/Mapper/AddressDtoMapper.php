<?php

namespace App\Service\CompanySearch\Mapper;

use App\Helper\Address\AddressHelper;
use App\Http\Dto\Address\AddressDto;
use App\Models\Address;

class AddressDtoMapper
{
    /**
     * @param Address $address
     *
     * @return AddressDto
     */
    public static function byModel(Address $address): AddressDto
    {
        $dto = new AddressDto();
        $dto->id = $address->id;
        $dto->region = $address->id;
        $dto->district = $address->id;
        $dto->postcode = $address->id;
        $dto->city = $address->id;
        $dto->street = $address->id;
        $dto->building = $address->id;
        $dto->frame = $address->id;
        $dto->room = $address->id;
        return $dto;
    }

    public static function byString(string|null $address): ?AddressDto
    {
        return $address ? AddressHelper::parse($address) : null;
    }
}
