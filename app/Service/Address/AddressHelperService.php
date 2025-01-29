<?php

namespace App\Service\Address;

use GuzzleHttp\Exception\GuzzleException;
use ReflectionException;

final class AddressHelperService
{
    public function __construct(
        private AddressService $service
    )
    {
    }

    /**
     * @param string $addressString
     *
     * @return int|null
     * @throws GuzzleException
     * @throws ReflectionException
     */
    public function getRegionCodeFromAddressString(string $addressString): ?int
    {
        if (empty($addressString)) {
            return null;
        }

        $address = $this->service->cleanAddress($addressString);
        $regionKladr = $address->region->kladr;
        if ($regionKladr === null) {
            return null;
        }

        return (int)ltrim(substr($regionKladr, 0, 2), '0');
    }

}
