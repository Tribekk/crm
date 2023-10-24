<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Типы МСП
 *
 * Class MSPEnum
 *
 * @method static MSPEnum TYPE_MICRO()
 * @method static MSPEnum TYPE_MINI()
 * @method static MSPEnum TYPE_MIDDLE()
 * @method static MSPEnum TYPE_NONE()
 *
 * @package App\Enums
 */
class MSPEnum extends Enum
{
    public const TYPE_MICRO = 'm7023';
    public const TYPE_MINI = 'm7024';
    public const TYPE_MIDDLE = 'm7025';
    public const TYPE_NONE = 'NONE';
    
    public static $texts = [
        self::TYPE_MICRO => 'Микропредприятия',
        self::TYPE_MINI => 'Малые предприятия',
        self::TYPE_MIDDLE => 'Средние предприятия',
        self::TYPE_NONE => 'Не относится к МСП',
    ];
    
    public static $short = [
        self::TYPE_MICRO => 'MICRO',
        self::TYPE_MINI => 'SMALL',
        self::TYPE_MIDDLE => 'MIDDLE',
    ];
    
    /**
     * @return null|string
     */
    public function getText(): ?string
    {
        return self::$texts[$this->getValue()] ?? null;
    }
    
    /**
     * @return null|string
     */
    public function getShort(): ?string
    {
        return self::$short[$this->getValue()] ?? null;
    }
    
}
