<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\UL;

use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

/**
 * Class BaseMap
 */
final class BaseULMap extends AbstractUpdateMap
{
    /**
     * @var array<string, string>
     */
    protected array $map = [
        'inn'               => 'inn',
        'ogrn'              => 'ogrn',
        'kpp'               => 'kpp',
        'okpo'              => 'okpo',
        'okato'             => 'okato',
        'oktmo'             => 'oktmo',
        'okopf'             => 'okopf',
        'opf'               => 'legal_form',
        'name'              => 'full_name',
        'short_name'        => 'short_name',
        'date_registration' => 'registration_date',
        'okved'             => 'okved',
        'okved_description' => 'okved_description',
        'region_code'       => 'region_code',
    ];

    /**
     * @return void
     */
    protected function map(): void
    {
        $entity = $this->bid->principal->toArray();

        foreach ($this->map as $key => $item) {
            $value = $entity[$item] ?? null;
            if ($value !== null) {
                $this->data[$key] = $entity[$item] ?? null;
            }
        }
    }
}
