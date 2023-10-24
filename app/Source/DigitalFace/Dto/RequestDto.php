<?php

declare(strict_types=1);

namespace App\Source\DigitalFace\Dto;

use App\Source\DigitalFace\Config\DigitalFaceAttribute;

use function in_array;

/**
 * Class RequestDto
 */
final class RequestDto extends AbstractDto
{
    /**
     * @param array $data
     *
     * @return void
     */
    protected function setData(array $data): void
    {
        if ($data !== []) {
            foreach ($data as $item) {
                if (in_array($item, DigitalFaceAttribute::ATTRIBUTES, true)) {
                    $this->data[] = $item;
                }
            }

            if (in_array(DigitalFaceAttribute::FULL, $data, true)) {
                $this->data = [DigitalFaceAttribute::FULL];
            }
        }
    }
}
