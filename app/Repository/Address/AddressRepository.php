<?php

namespace App\Repository\Address;

use App\Http\Dto\Address\AddressDto;
use App\Models\Address;

class AddressRepository
{
    /**
     * @param AddressDto $dto
     *
     * @return Address
     * @throws \ReflectionException
     */
    public function updateOrCreate(AddressDto $dto): Address
    {
        if (!empty($dto->id) && $address = Address::find($dto->id)) {
            $address->forceFill($dto->toArray())->save();
            return $address;
        }
        return Address::create($dto->toArray());
    }

    /**
     * @param string $str
     *
     * @return Address|null
     */
    public function find(string $str): Address|null
    {
        return Address::where('str', $str)->first();
    }
}
