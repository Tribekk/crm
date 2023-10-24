<?php

namespace App\Service\Documents\Ecp\Facades;

use App\Service\Ecp\Fakes\HashFake;
use Illuminate\Support\Facades\Facade;

/**
 * Class EcpHash
 *
 * @method static string make(string $content)
 * @method static string makeFromFile(string $path)  - $path - абсолютый путь до файла
 *
 * @see \App\Service\Ecp\Hash
 *
 * @package App\Service\Ecp\Facades
 */
class EcpHash extends Facade
{
    /**
     * @return \App\Service\Ecp\Fakes\HashFake
     */
    public static function fake(): HashFake
    {
        static::swap($fake = new HashFake());

        return $fake;
    }

    /**
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return EcpHash::class;
    }
}
