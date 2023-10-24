<?php

namespace App\Enums;

/**
 * @method static PledgeTypeEnum TRANSPORT()
 * @method static PledgeTypeEnum EQUIPMENT()
 * @method static PledgeTypeEnum MACHINERY()
 * @method static PledgeTypeEnum GOODS()
 * @method static PledgeTypeEnum REAL_ESTATE()
 */
class PledgeTypeEnum extends AbstractEnum
{
    public const TRANSPORT = 'TRANSPORT';
    public const EQUIPMENT = 'EQUIPMENT';
    public const MACHINERY = 'MACHINERY';
    public const GOODS = 'GOODS';
    public const REAL_ESTATE = 'REAL_ESTATE';
    
    /**
     * @var array|string[]
     */
    protected static array $texts = [
        self::TRANSPORT => 'Транспортные средства',
        self::EQUIPMENT => 'Оборудование',
        self::MACHINERY => 'Спецтехника',
        self::GOODS => 'Товары в обороте',
        self::REAL_ESTATE => 'Недвижимость',
    ];
    
}
