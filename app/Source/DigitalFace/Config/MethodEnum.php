<?php

declare(strict_types=1);

namespace App\Source\DigitalFace\Config;

/**
 * Class MethodEnum
 */
final class MethodEnum
{
    /**
     * @var string
     */
    public const GET = 'get';

    /**
     * @var string
     */
    public const UPDATE = 'update';

    /**
     * @var string
     */
    public const UPLOAD = 'upload';

    /**
     * @var string
     */
    public const DOWNLOAD = 'download';

    /**
     * @var array
     */
    public const METHODS = [
        self::GET,
        self::UPDATE,
        self::UPLOAD,
        self::DOWNLOAD,
    ];
}
