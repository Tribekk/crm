<?php

declare(strict_types=1);

namespace App\Http\Dto\Address;

class AddressDto
{
    public ?string $id = null;
    public ?string $region = null;
    public ?string $district = null;
    public ?string $postcode = null;
    public ?string $city = null;
    public ?string $street = null;
    public ?string $building = null;
    public ?string $frame = null;
    public ?string $room = null;

    public function isEmpty(): bool
    {
        return empty($this->region)
            && empty($this->district)
            && empty($this->postcode)
            && empty($this->city);
    }
}
