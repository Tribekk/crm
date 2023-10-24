<?php

declare(strict_types=1);

namespace App\Source\DigitalFace\Dto;

use App\Source\DigitalFace\Config\DigitalFaceAttribute;

use function in_array;

/**
 * Class UploadDto
 */
final class UploadDto extends AbstractDto
{
    /**
     * @var mixed
     */
    private mixed $file;

    /**
     * @param array $data
     *
     * @return void
     */
    protected function setData(array $data): void
    {
        if ($data !== []) {
            foreach ($data as $key => $item) {
                if (in_array($key, DigitalFaceAttribute::DOCS, true)) {
                    $this->data[$key] = $item;
                }
            }

            $this->file = $data['file'] ?? '';
        }
    }

    /**
     * @return mixed
     */
    public function getFile(): mixed
    {
        return $this->file;
    }
}
