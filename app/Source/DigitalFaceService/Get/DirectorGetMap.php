<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Get;

use App\Enums\PersonTypeEnum;

use function array_values;

/**
 * Class DirectorGetMap
 */
final class DirectorGetMap extends AbstractGetMap
{
    /**
     * @var array<string, string>
     */
    protected array $maps = [
        'director' => 'relate',
    ];

    /**
     * @var array<string, string>
     */
    protected array $cast = [
        'director' => 'getDirector',
    ];

    /**
     * @param array $data
     *
     * @return array
     */
    protected function getDirector(array $data): array
    {
        $result = [];

        foreach ($data as $key => $item) {
            if (isset($item['is_director']) && $item['is_director']) {
                $result[$key]['type'] = PersonTypeEnum::DIRECTOR;
                $result[$key] += $this->peopleMap($item);
            }
        }

        return array_values($result);
    }
}
