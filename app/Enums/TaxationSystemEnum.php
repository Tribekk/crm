<?php

namespace App\Enums;

/**
 * @method static TaxationSystemEnum OSNO()
 * @method static TaxationSystemEnum USN_6()
 * @method static TaxationSystemEnum USN_15()
 * @method static TaxationSystemEnum ENVD()
 * @method static TaxationSystemEnum ESHN()
 * @method static TaxationSystemEnum PATENT()
 * @method static TaxationSystemEnum OTHER()
 */
class TaxationSystemEnum extends AbstractEnum
{
    public const OSNO = 'OSNO';
    public const USN_6 = 'USN_6';
    public const USN_15 = 'USN_15';
    public const ENVD = 'ENVD';
    public const ESHN = 'ESHN';
    public const PATENT = 'PATENT';
    public const OTHER = 'OTHER';
    
    /**
     * @var array|string[]
     */
    protected static array $texts = [
        self::OSNO => 'ОСНО',
        self::USN_6 => 'УСН (6%)',
        self::USN_15 => 'УСН (15%)',
        self::ENVD => 'ЕНВД',
        self::ESHN => 'ЕСХН',
        self::PATENT => 'Патент',
        self::OTHER => 'Иное',
    ];
    
}
