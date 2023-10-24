<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use App\Enums\Traits\ExtendedEnum;

/**
 * Виды доставки
 *
 * Class DeliveryTypeEnum
 *
 * @method static DeliveryTypeEnum PICKUP() Самовывоз
 * @method static DeliveryTypeEnum POST() Почта России
 * @method static DeliveryTypeEnum COURIER() Курьер банка
 * @method static DeliveryTypeEnum COURIER_CLIENT() Курьер клиента
 * @method static DeliveryTypeEnum COURIER_DHL() Курьерская служба DHL
 * @method static DeliveryTypeEnum EMS_POST() EMS Почта России
 *
 * @package App\Enums
 */
class DeliveryTypeEnum extends AbstractEnum
{
    use ExtendedEnum;
    
    /** Самовывоз */
    public const PICKUP = 'PICKUP';
    
    /** Почта России */
    public const POST = 'POST';
    
    /** Курьер клиента */
    public const COURIER_CLIENT = 'COURIER_CLIENT';
    
    /** Курьер банка */
    public const COURIER = 'COURIER';
    
    /**Курьерская служба DHL*/
    public const COURIER_DHL = 'COURIER_DHL';
    
    /** EMS Почта России */
    public const EMS_POST = 'EMS_POST';
    
    /**
     * @var array
     */
    protected static array $texts = [
        self::PICKUP => 'Самовывоз',
        self::POST => 'Почта России',
        self::COURIER_CLIENT => 'Курьер клиента',
        self::COURIER => 'Курьер банка',
        self::COURIER_DHL => 'Курьерская служба DHL',
        self::EMS_POST => 'EMS Почта России',
    ];
    
}
