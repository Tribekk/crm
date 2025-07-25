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

        $dto->postcode = (new PostcodeParse())->parse($address);
        $dto->region = (new RegionParse())->parse($address);
        $dto->district = (new DistrictParse())->parse($address);
        $dto->city = (new CityParse())->parse($address);
        $dto->street = (new StreetParse())->parse($address);
        $dto->building = (new BuildingParse())->parse($address);
        $dto->frame = (new FrameParse())->parse($address);
        if ($dto->building === $dto->frame) {
            $dto->frame = null;
        }
        $dto->room = (new RoomParse())->parse($address);
        return $dto;
    }
}
