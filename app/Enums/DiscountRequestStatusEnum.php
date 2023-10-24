<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use App\Enums\Traits\WithTitle;
use App\Enums\Contracts\HasTitle;

/**
 * @method static DiscountRequestStatusEnum REQUESTED() - скидка запрошена
 * @method static DiscountRequestStatusEnum APPROVED()  - скидка согласована банком
 * @method static DiscountRequestStatusEnum DECLINED()  - банк отклонил скидку
 */
class DiscountRequestStatusEnum extends Enum implements HasTitle
{
   use WithTitle;
    
    public const REQUESTED = 'REQUESTED';
    public const APPROVED = 'APPROVED';
    public const DECLINED = 'DECLINED';
    
    /**
     * @var string[]
     */
    public static array $titles = [
        self::REQUESTED => 'Скидка запрошена',
        self::APPROVED => 'Скидка согласована',
        self::DECLINED => 'Скидка отклонена',
    ];
    
}
