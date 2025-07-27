<?php

namespace App\Service\CompanySearch\Mapper;

use App\Http\Dto\Address\AddressDto;
use App\Models\Address;
use App\Source\Dadata\DadataSource;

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
        $dto->country = $address->country;
        $dto->country_iso_code = $address->country_iso_code;
        $dto->federal_district = $address->federal_district;
        $dto->region = $address->region;
        $dto->region_type = $address->region_type;
        $dto->region_type_full = $address->region_type_full;
        $dto->region_with_type = $address->region_with_type;
        $dto->area = $address->area;
        $dto->area_type = $address->area_type;
        $dto->area_type_full = $address->area_type_full;
        $dto->area_with_type = $address->area_with_type;
        $dto->city = $address->city;
        $dto->city_type = $address->city_type;
        $dto->city_type_full = $address->city_type_full;
        $dto->city_with_type = $address->city_with_type;
        $dto->city_area = $address->city_area;
        $dto->city_district = $address->city_district;
        $dto->city_district_type = $address->city_district_type;
        $dto->city_district_type_full = $address->city_district_type_full;
        $dto->city_district_with_type = $address->city_district_with_type;
        $dto->settlement = $address->settlement;
        $dto->settlement_type = $address->settlement_type;
        $dto->settlement_type_full = $address->settlement_type_full;
        $dto->settlement_with_type = $address->settlement_with_type;
        $dto->street = $address->street;
        $dto->street_type = $address->street_type;
        $dto->street_type_full = $address->street_type_full;
        $dto->street_with_type = $address->street_with_type;
        $dto->stead = $address->stead;
        $dto->stead_type = $address->stead_type;
        $dto->stead_type_full = $address->stead_type_full;
        $dto->house = $address->house;
        $dto->house_type = $address->house_type;
        $dto->house_type_full = $address->house_type_full;
        $dto->block = $address->block;
        $dto->block_type = $address->block_type;
        $dto->block_type_full = $address->block_type_full;
        $dto->entrance = $address->entrance;
        $dto->floor = $address->floor;
        $dto->flat = $address->flat;
        $dto->flat_type = $address->flat_type;
        $dto->flat_type_full = $address->flat_type_full;
        $dto->room = $address->room;
        $dto->room_type = $address->room_type;
        $dto->room_type_full = $address->room_type_full;
        $dto->fias_id = $address->fias_id;
        $dto->kladr_id = $address->kladr_id;
        $dto->okato = $address->okato;
        $dto->oktmo = $address->oktmo;
        $dto->unparsed_parts = $address->unparsed_parts;
        return $dto;
    }

    public static function byString(string|null $address): ?AddressDto
    {
        return $address ? (new DadataSource())->address($address) : null;
    }
}
