<?php

declare(strict_types=1);

namespace App\Http\Dto\Address;

use App\Models\Base\Traits\ArrayableDTO;

class AddressDto
{
    use ArrayableDTO;

    public ?string $id = null;
    public ?string $str = null;
    public ?string $country = null;
    public ?string $country_iso_code = null;
    public ?string $postal_code = null;
    public ?string $federal_district = null;
    public ?string $region = null;
    public ?string $region_type = null;
    public ?string $region_type_full = null;
    public ?string $region_with_type = null;
    public ?string $area = null;
    public ?string $area_type = null;
    public ?string $area_type_full = null;
    public ?string $area_with_type = null;
    public ?string $city = null;
    public ?string $city_type = null;
    public ?string $city_type_full = null;
    public ?string $city_with_type = null;
    public ?string $city_area = null;
    public ?string $city_district = null;
    public ?string $city_district_type = null;
    public ?string $city_district_type_full = null;
    public ?string $city_district_with_type = null;
    public ?string $settlement = null;
    public ?string $settlement_type = null;
    public ?string $settlement_type_full = null;
    public ?string $settlement_with_type = null;
    public ?string $street = null;
    public ?string $street_type = null;
    public ?string $street_type_full = null;
    public ?string $street_with_type = null;
    public ?string $stead = null;
    public ?string $stead_type = null;
    public ?string $stead_type_full = null;
    public ?string $house = null;
    public ?string $house_type = null;
    public ?string $house_type_full = null;
    public ?string $block = null;
    public ?string $block_type = null;
    public ?string $block_type_full = null;
    public ?string $entrance = null;
    public ?string $floor = null;
    public ?string $flat = null;
    public ?string $flat_type = null;
    public ?string $flat_type_full = null;
    public ?string $room = null;
    public ?string $room_type = null;
    public ?string $room_type_full = null;
    public ?string $fias_id = null;
    public ?string $kladr_id = null;
    public ?string $okato = null;
    public ?string $oktmo = null;
    public ?string $unparsed_parts = null;

    public function isEmpty(): bool
    {
        return empty($this->region)
            && empty($this->district)
            && empty($this->postal_code)
            && empty($this->city);
    }
}
