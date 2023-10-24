<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Get;

/**
 * Class MapsEnum
 */
final class MapsEnum
{
    /**
     * @var string
     */
    public const PRINCIPAL = 'principal';

    /**
     * @var string
     */
    public const DIRECTOR = 'director';

    /**
     * @var string
     */
    public const SHAREHOLDER = 'shareholder';

    /**
     * @var string
     */
    public const BENEFICIARY = 'beneficiary';

    /**
     * @var string
     */
    public const LICENSE = 'license';

    /**
     * @var string
     */
    public const CUSTOMER = 'customer';

    /**
     * @var string
     */
    public const DOCUMENT = 'doc';

    /**
     * @var string
     */
    public const FINANCE = 'finance';

    /**
     * @var array
     */
    public const MAPS = [
        self::PRINCIPAL   => EntityGetMap::class,
        self::DIRECTOR    => DirectorGetMap::class,
        self::SHAREHOLDER => ShareholderGetMap::class,
        self::BENEFICIARY => BeneficiaryGetMap::class,
        self::LICENSE     => LicenseGetMap::class,
        self::CUSTOMER    => EntityGetMap::class,
        self::DOCUMENT    => DocumentGetMap::class,
        self::FINANCE     => FinanceGetMap::class,
    ];

    /**
     * @var array
     */
    public const FULL = [
        self::PRINCIPAL   => EntityGetMap::class,
        self::DIRECTOR    => DirectorGetMap::class,
        self::SHAREHOLDER => ShareholderGetMap::class,
        self::BENEFICIARY => BeneficiaryGetMap::class,
        self::LICENSE     => LicenseGetMap::class,
        self::DOCUMENT    => DocumentGetMap::class,
        self::FINANCE     => FinanceGetMap::class,
    ];
}
