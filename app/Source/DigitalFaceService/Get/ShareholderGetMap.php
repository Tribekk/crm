<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Get;

use App\Enums\PersonTypeEnum;

/**
 * Class ShareholderMap
 */
final class ShareholderGetMap extends AbstractGetMap
{
    /**
     * @var array<string, string>
     */
    protected array $maps = [
        'shareholder' => 'relate',
    ];

    /**
     * @var array<string, string>
     */
    protected array $cast = [
        'shareholder' => 'getShareholder',
    ];

    /**
     * @param array $data
     *
     * @return array
     */
    protected function getShareholder(array $data): array
    {
        $result = [];

        foreach ($data as $key => $item) {
            $isShareholder = isset($item['is_shareholder']) && $item['is_shareholder'];
            $isFounder = isset($item['is_founder']) && $item['is_founder'];

            if ($isShareholder || $isFounder) {
                $result[$item['type']][$key]['is_resident'] = true;
                $result[$item['type']][$key]['share'] = $item['share'] ?? 0.0;

                if ($item['type'] === PersonTypeEnum::FL) {
                    $result[$item['type']][$key]['type'] = PersonTypeEnum::SHAREHOLDER;
                    $result[$item['type']][$key] += $this->peopleMap($item);
                } else {
                    $result[$item['type']][$key]['full_name'] = $item['name'];
                    $result[$item['type']][$key]['inn'] = $item['inn'];
                    $result[$item['type']][$key]['ogrn'] = $item['ogrn'];

                    if (isset($item['addresses']) && $item['addresses'] !== []) {
                        foreach ($item['addresses'] as $k => $address) {
                            $result[$item['type']][$key][$this->addressType[$k]] = $this->getAddressFormat($address);
                        }
                    }
                }
            }
        }

        return $result;
    }
}
