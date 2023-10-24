<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Get;

use function array_values;

/**
 * Class LicenseMap
 */
final class LicenseGetMap extends AbstractGetMap
{
    /**
     * @var array<string,string>
     */
    protected array $maps = [
        'license' => 'licenses',
    ];

    /**
     * @var array<string,string>
     */
    protected array $cast = [
        'license' => 'getLicense',
    ];

    /**
     * @param array $data
     *
     * @return array
     */
    protected function getLicense(array $data): array
    {
        $result = [];

        foreach ($data as $key => $item) {
            $dateEnd = isset($item['date_end']) ? $this->date($item['date_end']) : null;
            $diff = $dateEnd ? $dateEnd->diffInDays(now()) > 180 : null;

            if (!$diff) {
                $result[$key]['is_accepted'] = !$dateEnd || $dateEnd >= now();
                isset($item['number']) && $result[$key]['number'] = $item['number'];
                isset($item['issuer']) && $result[$key]['issuer'] = $item['issuer'];
                isset($item['source']) && $result[$key]['source'] = $item['source'];
                isset($item['date']) && $result[$key]['date'] = $this->date($item['date']);
                isset($item['date_start']) && $result[$key]['date_start'] = $this->date($item['date_start']);
                isset($item['date_end']) && $result[$key]['date'] = $dateEnd;
                isset($item['status']) && $result[$key]['status'] = $item['status'];

                isset($item['addresses']) && $result[$key]['addresses'] = $item['addresses'];
                isset($item['services']) && $result[$key]['services'] = $item['services'];
                if (isset($item['activity'])) {
                    $result[$key]['activity'] = $item['activity'];
                } else {
                    $result[$key]['activity'] = $item['services'][0] ?? null;
                }
            }
        }

        return array_values($result);
    }
}
