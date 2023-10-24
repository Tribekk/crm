<?php

namespace App\Service\Documents\EcpSigning\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static HashTypeEnum HASH_ECP()            - Хеш файла на основе ГОСТ, для открепленной подписи
 * @method static HashTypeEnum HASH_BASE_64()        - Хеш файла полученный с помощью base64_encode
 */
class HashTypeEnum extends Enum
{
    /** @var int Хеш файла на основе ГОСТ, для открепленной подписи */
    public const HASH_ECP = 0;
    /** @var int Хеш файла полученный с помощью base64_encode */
    public const HASH_BASE_64 = 1;
}
