<?php

namespace App\Service\Documents\EcpSigning;

use App\Service\Documents\Ecp\Facades\EcpHash;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use Illuminate\Support\Facades\File;

class HashMaker
{
    /**
     * @param HashTypeEnum $type
     */
    public function __construct(
        private HashTypeEnum $type
    )
    {
    }

    /**
     * @param HashTypeEnum $type
     *
     * @return static
     */
    public static function using(HashTypeEnum $type): self
    {
        return new self($type);
    }

    /**
     * @param string $content
     *
     * @return string
     */
    public function make(string $content): string
    {
        if ($this->type->equals(HashTypeEnum::HASH_BASE_64())) {
            return base64_encode($content);
        }

        return EcpHash::make($content);
    }

    /**
     * @param string $path - абсолютный путь до файла
     *
     * @return string
     */
    public function makeFromFile(string $path): string
    {
        if ($this->type->equals(HashTypeEnum::HASH_BASE_64())) {
            return base64_encode(File::get($path));
        }

        return EcpHash::makeFromFile($path);
    }
}
