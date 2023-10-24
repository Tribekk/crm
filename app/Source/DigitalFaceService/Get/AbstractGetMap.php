<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Get;

use stdClass;
use Carbon\Carbon;
use App\Models\Base\Address;
use App\Service\Address\AddressService;

use function method_exists;

/**
 * Class AbstractGetMap
 */
abstract class AbstractGetMap
{
    /**
     * @var array<string, string>
     */
    protected array $maps = [];

    /**
     * @var array<string, string>
     */
    protected array $cast = [];

    /**
     * @var array<string, string>
     */
    protected array $addressType = [
        'birth' => 'birth_place',
        'legal' => 'address',
        'real'  => 'real_address',
        'post'  => 'post_address',
    ];

    /**
     * @return array
     */
    public function map(): array
    {
        return $this->maps;
    }

    /**
     * @param string $k
     * @param mixed $value
     *
     * @return mixed
     */
    public function cast(string $k, mixed $value): mixed
    {
        $methodCast = $this->getCast($k);

        if ($methodCast && method_exists($this, $methodCast)) {
            $dataCast = $this->{$methodCast}($value);
        } else {
            $dataCast = $value;
        }

        return $dataCast;
    }

    /**
     * @param string $date
     *
     * @return Carbon
     */
    protected function date(string $date): Carbon
    {
        return Carbon::parse($date);
    }

    /**
     * @param string $key
     *
     * @return null|string
     */
    protected function getCast(string $key): ?string
    {
        return $this->cast[$key] ?? null;
    }

    /**
     * @param array $item
     *
     * @return array
     */
    protected function peopleMap(array $item): array
    {
        isset($item['first_name']) && $result['first_name'] = $item['first_name'];
        isset($item['last_name']) && $result['last_name'] = $item['last_name'];
        isset($item['middle_name']) && $result['middle_name'] = $item['middle_name'];
        isset($item['innfl']) && $result['inn'] = $item['innfl'];
        isset($item['snils']) && $result['snils'] = $item['snils'];
        isset($item['citizenship']) && $result['citizenship'] = $item['citizenship'];
        isset($item['birth_date']) && $result['birth_date'] = $item['birth_date'];
        isset($item['document_type']) && $result['document_type'] = $item['document_type'];
        isset($item['document_series']) && $result['document_series'] = $item['document_series'];
        isset($item['document_number']) && $result['document_number'] = $item['document_number'];
        isset($item['document_date']) && $result['document_date'] = $item['document_date'];
        isset($item['document_expiration_date']) && $result['document_expiration_date']
            = $item['document_expiration_date'];
        isset($item['document_code']) && $result['document_code'] = $item['document_code'];
        isset($item['document_issued']) && $result['document_issued'] = $item['document_issued'];
        isset($item['position']) && $result['position'] = $item['position'];
        $result['share'] = $item['share'] ?? 0.0;
        isset($item['gender']) && $result['gender'] = $item['gender'];
        isset($item['marital_status']) && $result['marital_status'] = $item['marital_status'];
        isset($item['phone']) && $result['contact_phone'] = $item['phone'];
        isset($item['email']) && $result['contact_email'] = $item['email'];
        isset($item['phone_secondary']) && $result['contact_phone_secondary'] = $item['phone_secondary'];
        isset($item['is_public_person']) && $result['is_public_person'] = $item['is_public_person'];
        isset($item['is_relative_to_public_person']) && $result['is_relative_to_public_person']
            = $item['is_relative_to_public_person'];
        isset($item['is_other_boards_of_directors']) && $result['other_boards_of_directors']
            = $item['is_other_boards_of_directors'];
        isset($item['basis_of_authority']) && $result['basis_of_authority'] = $item['basis_of_authority'];
        isset($item['eio_protocol_number']) && $result['eio_protocol_number'] = $item['eio_protocol_number'];
        isset($item['eio_protocol_date']) && $result['eio_protocol_date'] = $item['eio_protocol_date'];

        if (isset($item['addresses']) && $item['addresses'] !== []) {
            foreach ($item['addresses'] as $k => $address) {
                $result[$this->addressType[$k]] = $this->getAddressFormat($address);
            }
        }

        return $result;
    }

    /**
     * @param array $address
     *
     * @return Address
     */
    protected function getAddressFormat(array $address): Address
    {
        return (new AddressService())->makeAddressFromKonturData($this->makeKonturFormat($address));
    }

    /**
     * @param array $data
     *
     * @return stdClass
     */
    protected function makeKonturFormat(array $data): stdClass
    {
        $object = new stdClass();
        $object->str = $data['str'] ?? '';
        $object->kladrCode = null;
        $object->zipCode = $data['zip_code'] ?? null;
        $object->regionName = (object)[
            'topoValue'     => $data['region_value'] ?? null,
            'topoShortName' => $data['region_short'] ?? null,
            'topoFullName'  => $data['region_full'] ?? null,
        ];
        $object->city = (object)[
            'topoValue'     => $data['city_value'] ?? null,
            'topoShortName' => $data['city_short'] ?? null,
            'topoFullName'  => $data['city_full'] ?? null,
        ];
        $object->settlement = (object)[
            'topoValue'     => $data['settlement_value'] ?? null,
            'topoShortName' => $data['settlement_short'] ?? null,
            'topoFullName'  => $data['settlement_full'] ?? null,
        ];
        $object->district = (object)[
            'topoValue'     => $data['district_value'] ?? null,
            'topoShortName' => $data['district_short'] ?? null,
            'topoFullName'  => $data['district_full'] ?? null,
        ];
        $object->street = (object)[
            'topoValue'     => $data['street_value'] ?? null,
            'topoShortName' => $data['street_short'] ?? null,
            'topoFullName'  => $data['street_full'] ?? null,
        ];
        $object->house = (object)[
            'topoValue'     => $data['building_value'] ?? null,
            'topoShortName' => $data['building_short'] ?? null,
            'topoFullName'  => $data['building_full'] ?? null,
        ];
        $object->flat = (object)[
            'topoValue'     => $data['flat_value'] ?? null,
            'topoShortName' => $data['flat_short'] ?? null,
            'topoFullName'  => $data['flat_full'] ?? null,
        ];

        return $object;
    }
}
