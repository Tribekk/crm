<?php

namespace App\Repository\Address;

use App\Http\Dto\Address\AddressDto;
use App\Models\Address;

class AddressRepository
{
    public function updateOrCreate(AddressDto $dto): Address
    {
        if (empty($dto->id)) {
            return Address::create($dto->toArray());
        }
        $address = Address::find($dto->id);
        if (!$address) {
            return Address::create($dto->toArray());
        }
        $address->forceFill($dto->toArray())->save();
        return $address;
    }
}
