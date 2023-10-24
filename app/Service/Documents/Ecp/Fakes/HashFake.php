<?php

namespace App\Service\Documents\Ecp\Fakes;

use App\Service\Ecp\Hash;

/**
 * Class HashFake
 *
 * @package App\Service\Ecp\Fakes
 */
class HashFake extends Hash
{
    /**
     * Hardcoded хеш файла по ГОСТУ. Чтобы на фронте не было ошибок при подписании на тестовых площадках
     *
     * @var string
     */
    private string $fileHash = 'DAE641066253AB4A12703A2CB8B6225369C7C65F8965C3257CC6DC783CD19910';

    /**
     * @param string $content
     * @param string $algorithm
     *
     * @return string
     */
    public function make(string $content, string $algorithm = self::GR3411_2012_256): string
    {
        return $this->fileHash;
    }

    /**
     * @param string $path
     * @param string $algorithm
     *
     * @return string
     */
    public function makeFromFile(string $path, string $algorithm = self::GR3411_2012_256): string
    {
        return $this->fileHash;
    }
}
