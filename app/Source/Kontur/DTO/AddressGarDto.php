<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

use App\Enums\AddressTypeEnum;

/**
 * Class AddressGarDto
 */
final class AddressGarDto
{
    /**
     * @var string
     */
    public string $inn;

    /**
     * @var string
     */
    public string $type = 'UL';

    /**
     * @var string
     */
    public string $type_address = AddressTypeEnum::LEGAL;

    /**
     * @var int|null
     */
    public ?int $fias_id;

    /**
     * @var string|null
     */
    public ?string $fias_uuid;

    /**
     * @var string|null
     */
    public ?string $zip_code;

    /**
     * @var string|null
     */
    public ?string $region_code;

    /**
     * @var string|null
     */
    public ?string $region_short;

    /**
     * @var string|null
     */
    public ?string $region_full;

    /**
     * @var string|null
     */
    public ?string $region_value;

    /**
     * @var string|null
     */
    public ?string $district_short;

    /**
     * @var string|null
     */
    public ?string $district_full;

    /**
     * @var string|null
     */
    public ?string $district_value;

    /**
     * @var string|null
     */
    public ?string $urban_short;

    /**
     * @var string|null
     */
    public ?string $urban_full;

    /**
     * @var string|null
     */
    public ?string $urban_value;

    /**
     * @var string|null
     */
    public ?string $city_short;

    /**
     * @var string|null
     */
    public ?string $city_full;

    /**
     * @var string|null
     */
    public ?string $city_value;

    /**
     * @var string|null
     */
    public ?string $settlement_short;

    /**
     * @var string|null
     */
    public ?string $settlement_full;

    /**
     * @var string|null
     */
    public ?string $settlement_value;

    /**
     * @var string|null
     */
    public ?string $planning_short;

    /**
     * @var string|null
     */
    public ?string $planning_full;

    /**
     * @var string|null
     */
    public ?string $planning_value;

    /**
     * @var string|null
     */
    public ?string $street_short;

    /**
     * @var string|null
     */
    public ?string $street_full;

    /**
     * @var string|null
     */
    public ?string $street_value;

    /**
     * @var string|null
     */
    public ?string $building_short;

    /**
     * @var string|null
     */
    public ?string $building_full;

    /**
     * @var string|null
     */
    public ?string $building_value;

    /**
     * @var string|null
     */
    public ?string $flat_short;

    /**
     * @var string|null
     */
    public ?string $flat_full;

    /**
     * @var string|null
     */
    public ?string $flat_value;

    /**
     * @var string|null
     */
    public ?string $room_short;

    /**
     * @var string|null
     */
    public ?string $room_full;

    /**
     * @var string|null
     */
    public ?string $room_value;

    /**
     * @param $args
     */
    public function transform($args): void
    {
        if (isset($args->legalAddress)) {
            $address = $args->legalAddress;
            isset($address->parsedAddressRFFias) && $fs = $address->parsedAddressRFFias;
            isset($address->parsedAddressRF) && $rf = $address->parsedAddressRF;

            $this->fias_id = isset($fs->fiasId) ? (int)$fs->fiasId : null;
            $this->fias_uuid = $fs->fiasGUID ?? null;
            $this->zip_code = $fs->zipCode ?? $rf->zipCode ?? null;
            $this->region_code = $fs->regionCode ?? $rf->regionCode ?? null;

            $this->region_short = $fs->region->topoShortName ?? $rf->regionName->topoShortName ?? null;
            $this->region_full = $fs->region->topoFullName ?? $rf->regionName->topoFullName ?? null;
            $this->region_value = $fs->region->topoValue ?? $rf->regionName->topoValue ?? null;

            $this->district_short = $fs->municipalDistrict->topoShortName ??
                $rf->district->topoShortName ?? null;
            $this->district_full = $fs->municipalDistrict->topoFullName ??
                $rf->district->topoFullName ?? null;
            $this->district_value = $fs->municipalDistrict->topoValue ?? $rf->district->topoValue ?? null;

            $this->urban_short = $fs->urbanSettlement->topoShortName ?? null;
            $this->urban_full = $fs->urbanSettlement->topoFullName ?? null;
            $this->urban_value = $fs->urbanSettlement->topoValue ?? null;

            $this->city_short = $fs->city->topoShortName ?? $rf->city->topoShortName ?? null;
            $this->city_full = $fs->city->topoFullName ?? $rf->city->topoFullName ?? null;
            $this->city_value = $fs->city->topoValue ?? $rf->city->topoValue ?? null;

            $this->settlement_short = $fs->settlement->topoShortName ??
                $rf->settlement->topoShortName ?? null;
            $this->settlement_full = $fs->settlement->topoFullName ?? $rf->settlement->topoFullName ?? null;
            $this->settlement_value = $fs->settlement->topoValue ?? $rf->settlement->topoValue ?? null;

            $this->planning_short = $fs->planningStructure->topoShortName ?? null;
            $this->planning_full = $fs->planningStructure->topoFullName ?? null;
            $this->planning_value = $fs->planningStructure->topoValue ?? null;

            $this->street_short = $fs->street->topoShortName ?? $rf->street->topoShortName ?? null;
            $this->street_full = $fs->street->topoFullName ?? $rf->street->topoFullName ?? null;
            $this->street_value = $fs->street->topoValue ?? $rf->street->topoValue ?? null;

            $buildingFIAS = isset($fs->buildings) ? $fs->buildings[0] : null;

            if ($buildingFIAS) {
                $this->building_short = $buildingFIAS->topoShortName ?? null;
                $this->building_full = $buildingFIAS->topoFullName ?? null;
                $this->building_value = $buildingFIAS->topoValue ?? null;
            } else {
                $this->building_short = $rf->house->topoShortName ?? null;
                $this->building_full = $rf->house->topoFullName ?? null;
                $this->building_value = $rf->house->topoValue ?? null;
            }

            $this->flat_short = $fs->flat->topoShortName ?? $rf->flat->topoShortName ?? null;
            $this->flat_full = $fs->flat->topoFullName ?? $rf->flat->topoFullName ?? null;
            $this->flat_value = $fs->flat->topoValue ?? $rf->flat->topoValue ?? null;

            $this->room_short = $fs->room->topoShortName ?? null;
            $this->room_full = $fs->room->topoFullName ?? null;
            $this->room_value = $fs->room->topoValue ?? null;
        }
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
