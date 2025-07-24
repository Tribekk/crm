<?php

namespace App\Helper\Address;

use App\Http\Dto\Address\AddressDto;

/**
 * Class Helper
 *
 * @package App\Helpers
 */
class AddressHelper
{
    public static function parse(?string $address): AddressDto
    {
        $dto = new AddressDto();
        if (empty($address)) {
            return $dto;
        }

        $dto->postcode = PostcodeParse::parse($address);
        $dto->region = RegionParse::parse($address);
        $dto->district = DistrictParse::parse($address);
        $dto->city = CityParse::parse($address);
        $dto->street = (new StreetParse())->parse($address);
        dd($dto->street);
        $dto->building = BuildingParse::parse($address);
        $dto->frame = FrameParse::parse($address);
        $dto->room = RoomParse::parse($address);
        return $dto;
    }
}
