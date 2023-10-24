<?php

namespace App\Enums;

/**
 * @method static PersonTypeEnum DIRECTOR()
 * @method static PersonTypeEnum SIGNER()
 * @method static PersonTypeEnum SHAREHOLDER()
 * @method static PersonTypeEnum BENEFICIARY()
 * @method static PersonTypeEnum FL()
 */
class PersonTypeEnum extends AbstractEnum
{
    public const DIRECTOR = 'DIRECTOR';
    public const SIGNER = 'SIGNER';
    public const SHAREHOLDER = 'SHAREHOLDER';
    public const BENEFICIARY = 'BENEFICIARY';
    public const FL = 'FL';
    
    protected static array $texts = [
        self::DIRECTOR => 'ЕИО',
        self::SIGNER => 'Подписант клиента',
        self::SHAREHOLDER => 'Акционер',
        self::BENEFICIARY => 'Берефициар',
        self::FL => 'Физическое лицо',
    ];
}
