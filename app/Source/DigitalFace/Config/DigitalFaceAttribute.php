<?php

declare(strict_types=1);

namespace App\Source\DigitalFace\Config;

/**
 * class AttributeEnum
 */
final class DigitalFaceAttribute
{
    /**
     * @var string
     */
    public const BASE = 'base';

    /**
     * @var string
     */
    public const ADDRESS = 'address';

    /**
     * @var string
     */
    public const LICENSES = 'licenses';

    /**
     * @var string
     */
    public const FINANCE = 'finance';

    /**
     * @var string
     */
    public const DOC = 'doc';

    /**
     * @var string
     */
    public const RELATE = 'relate';

    /**
     * @var string
     */
    public const ANALYTIC = 'analytic';

    /**
     * @var string
     */
    public const ADDITIONAL = 'additional';

    /**
     * @var string
     */
    public const SITE = 'site';

    /**
     * @var string
     */
    public const BANK = 'bank';

    /**
     * @var string
     */
    public const FULL = 'full';

    /**
     * @var string
     */
    public const WEIGHT = 'weight';

    /**
     * @var string
     */
    public const DATA = 'data';

    /**
     * @var string
     */
    public const TYPE = 'type';

    /**
     * @var int
     */
    public const WEIGHT_LOW = 1;

    /**
     * @var int
     */
    public const WEIGHT_HIGH = 2;

    /**
     * @var array
     */
    public const ATTRIBUTES = [
        self::BASE,
        self::ADDRESS,
        self::LICENSES,
        self::FINANCE,
        self::DOC,
        self::RELATE,
        self::ANALYTIC,
        self::ADDITIONAL,
        self::SITE,
        self::BANK,
    ];
    /**
     * @var array
     */
    public const DOCS = [
        'weight',
        'name',
        'type',
        'title',
        'certificate',
        'validation_status',
        'validation_date',
        'user_type',
        'thumbprint',
    ];

    /**
     * @var array
     */
    public const UPDATE = [
        self::BASE,
        self::ADDRESS,
        self::LICENSES,
        self::FINANCE,
        self::DOC,
        self::RELATE,
        self::ANALYTIC,
        self::ADDITIONAL,
        self::SITE,
        self::BANK,
    ];
}
