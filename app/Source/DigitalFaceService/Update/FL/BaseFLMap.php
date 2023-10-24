<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\FL;

use App\Models\Person;
use ReflectionException;
use App\Source\DigitalFace\Config\DigitalFaceAttribute;
use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

/**
 * Class BaseFLMap
 */
final class BaseFLMap extends AbstractUpdateMap
{
    /**
     * @var array<string, string>
     */
    protected array $map = [
        'first_name'                   => 'first_name',
        'last_name'                    => 'last_name',
        'middle_name'                  => 'middle_name',
        'inn'                          => 'inn',
        'snils'                        => 'snils',
        'citizenship'                  => 'citizenship',
        'is_resident'                  => '',
        'birth_date'                   => 'birth_date',
        'document_type'                => 'document_type',
        'document_series'              => 'document_series',
        'document_number'              => 'document_number',
        'document_date'                => 'document_date',
        'document_expiration_date'     => 'document_expiration_date',
        'document_code'                => 'document_code',
        'document_issued'              => 'document_issued',
        'gender'                       => 'gender',
        'is_public_person'             => 'is_public_person',
        'is_relative_to_public_person' => 'is_relative_to_public_person',
        'is_other_boards_of_directors' => 'other_boards_of_directors',
        'email'                        => 'contact_email',
        'phone'                        => 'contact_phone',
        'phone_secondary'              => 'contact_phone_secondary',
        'marital_status'               => 'marital_status',
    ];

    /**
     * @var array<string, string>
     */
    private array $address = [
        'legal' => 'address',
        'real'  => 'real_address',
        'birth' => 'birth_place',
    ];

    /**
     * @throws ReflectionException
     */
    protected function map(): void
    {
        if ($this->bid->principal->isIp()) {
            $peoples = $this->bid->principal->beneficiaries;
        } else {
            $peoples = $this->bid->principal->persons;

            $shareholdersIDs = $this->bid->principal->shareholders()
                ->where('shareholder_type', Person::class)
                ->pluck('shareholder_id')
                ->toArray();

            if ($shareholdersIDs !== []) {
                $shareholders = Person::query()->whereIn('id', $shareholdersIDs)->get();
                $peoples = $peoples->merge($shareholders);
            }
        }

        foreach ($peoples as $key => $people) {
            if (isset($people->inn)) {
                foreach ($this->map as $k => $item) {
                    $value = $this->cast($k, $people->{$item} ?? null);
                    if ($value !== null) {
                        $this->data[$key][DigitalFaceAttribute::BASE][$k] = $this->cast($k, $people->{$item} ?? null);
                    }
                }

                foreach ($this->address as $k => $address) {
                    $this->data[$key][DigitalFaceAttribute::ADDRESS][$k] = $this->parseAddress(
                        $people->{$address} ?? [],
                        $k
                    );
                }
            }
        }
    }

    /**
     * @param string $key
     * @param mixed|null $data
     *
     * @return mixed
     */
    private function cast(string $key, mixed $data = null): mixed
    {
        if ($data) {
            $enums = ['document_type', 'gender', 'marital_status'];

            if (in_array($key, $enums, true)) {
                $value = $data->getKey();
                $data = $value !== 'UNKNOWN' ? $value : null;
            }
        }

        return $data;
    }
}
