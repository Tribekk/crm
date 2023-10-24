<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Get;

use App\Enums\PersonTypeEnum;

use function array_values;

/**
 * Class BeneficiaryMap
 */
final class BeneficiaryGetMap extends AbstractGetMap
{
    /**
     * @var array<string, string>
     */
    protected array $maps = [
        'beneficiary' => 'relate',
    ];

    /**
     * @var array<string, string>
     */
    protected array $cast = [
        'beneficiary' => 'getBeneficiary',
    ];

    /**
     * @param array $data
     *
     * @return array
     */
    protected function getBeneficiary(array $data): array
    {
        $result = [];

        foreach ($data as $key => $item) {
            if (isset($item['is_beneficiary']) && $item['is_beneficiary']) {
                $result[$key]['type'] = PersonTypeEnum::BENEFICIARY;
                $result[$key] += $this->peopleMap($item);
            }
        }

        return array_values($result);
    }
}
