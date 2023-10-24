<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\UL;

use ReflectionException;
use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

/**
 * Class AddressMap
 */
final class AddressULMap extends AbstractUpdateMap
{
    /**
     * @var array<string, string>
     */
    protected array $map = [
        'legal' => 'legal_address',
        'post'  => 'post_address',
        'real'  => 'real_address',
    ];

    /**
     * @return void
     * @throws ReflectionException
     */
    protected function map(): void
    {
        $entity = $this->bid->principal->toArray();

        foreach ($this->map as $key => $value) {
            if (isset($entity[$value])) {
                $this->data[$key] = $this->parseAddress($entity[$value], $key);
            }
        }
    }
}
