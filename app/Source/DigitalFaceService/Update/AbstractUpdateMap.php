<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update;

use App\Models\Bids\Bid;
use ReflectionException;
use App\Models\Base\Address;
use App\Source\DigitalFaceService\Update\UL\BaseULMap;
use App\Source\DigitalFaceService\Update\UL\SiteULMap;
use App\Source\DigitalFaceService\Update\UL\BankULMap;
use App\Source\DigitalFaceService\Update\UL\RelateULMap;
use App\Source\DigitalFace\Config\DigitalFaceAttribute;
use App\Source\DigitalFaceService\Update\UL\AddressULMap;
use App\Source\DigitalFaceService\Update\UL\FinanceULMap;
use App\Source\DigitalFaceService\Update\UL\LicenseULMap;
use App\Source\DigitalFaceService\Update\UL\AdditionalULMap;

/**
 * Class AbstractUpdateMap
 */
abstract class AbstractUpdateMap
{
    /**
     * @var array
     */
    public const UL_MAPS = [
        DigitalFaceAttribute::BASE       => BaseULMap::class,
        DigitalFaceAttribute::ADDRESS    => AddressULMap::class,
        DigitalFaceAttribute::LICENSES   => LicenseULMap::class,
        DigitalFaceAttribute::FINANCE    => FinanceULMap::class,
        DigitalFaceAttribute::ADDITIONAL => AdditionalULMap::class,
        DigitalFaceAttribute::SITE       => SiteULMap::class,
        DigitalFaceAttribute::RELATE     => RelateULMap::class,
        DigitalFaceAttribute::BANK       => BankULMap::class,
    ];

    /**
     * @var array<string, string>
     */
    protected array $map = [];

    /**
     * @var array
     */
    protected array $data = [];

    /**
     * @param Bid $bid
     */
    public function __construct(protected Bid $bid)
    {
        $this->map();
    }

    /**
     * @return array
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @return void
     */
    abstract protected function map(): void;

    /**
     * @return array
     */
    public function getMap(): array
    {
        return $this->map;
    }

    /**
     * @param mixed  $data
     * @param string $type
     *
     * @return array
     * @throws ReflectionException
     */
    protected function parseAddress(mixed $data, string $type): array
    {
        if ($data instanceof Address) {
            $data = $data->toArray();
        }

        $result['data'] = $data;
        $result['str'] = $data['str'] ?? null;
        $result['zip_code'] = $data['postcode'] ?? null;
        $result['region_short'] = $data['region']['type'] ?? null;
        $result['region_full'] = $data['region']['type_full'] ?? null;
        $result['region_value'] = $data['region']['name'] ?? null;
        $result['district_short'] = $data['district']['type'] ?? null;
        $result['district_full'] = $data['district']['type_full'] ?? null;
        $result['district_value'] = $data['district']['name'] ?? null;
        $result['city_short'] = $data['city']['type'] ?? null;
        $result['city_full'] = $data['city']['type_full'] ?? null;
        $result['city_value'] = $data['city']['name'] ?? null;
        $result['settlement_short'] = $data['settlement']['type'] ?? null;
        $result['settlement_full'] = $data['settlement']['type_full'] ?? null;
        $result['settlement_value'] = $data['settlement']['name'] ?? null;
        $result['street_short'] = $data['street']['type'] ?? null;
        $result['street_full'] = $data['street']['type_full'] ?? null;
        $result['street_value'] = $data['street']['name'] ?? null;
        $result['building_short'] = $data['house']['type'] ?? null;
        $result['building_full'] = $data['house']['type_full'] ?? null;

        if (isset($data['house']['name'])) {
            $result['building_value'] = $data['bulk']['name'] ? $data['house']['name'] . $data['bulk']['name'] : $data['house']['name'];
        }

        $result['flat_short'] = $data['flat']['type'] ?? null;
        $result['flat_full'] = $data['flat']['type_full'] ?? null;
        $result['flat_value'] = $data['flat']['name'] ?? null;
        $result['type'] = $type;

        return $result;
    }
}
