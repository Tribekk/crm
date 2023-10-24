<?php

declare(strict_types=1);

namespace App\Source\DigitalFace\Dto;

use App\Source\DigitalFace\Config\DigitalFaceAttribute;

use function in_array;

/**
 * Class UpdateDto
 */
final class UpdateDto extends AbstractDto
{
    /**
     * @param array $data
     *
     * @return void
     */
    protected function setData(array $data): void
    {
        foreach ($data as $key => $item) {
            if ($key === DigitalFaceAttribute::WEIGHT) {
                $this->data[$key] = $item;
            }

            if ($key === DigitalFaceAttribute::TYPE) {
                $this->data[$key] = $item;
            }

            if ($key === DigitalFaceAttribute::DATA) {
                foreach ($item as $k => $value) {
                    if (in_array($k, DigitalFaceAttribute::UPDATE, true)) {
                        $this->data[$key][$k] = $value;
                    }
                }
            }
        }
    }
}
