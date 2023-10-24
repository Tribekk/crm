<?php

namespace App\Enums;

use App\Enums\Contracts\HasTitle;
use App\Enums\Traits\ExtendedEnum;
use App\Enums\Traits\WithTitle;
use MyCLabs\Enum\Enum;

/**
 * @method static BidProcessingStatusEnum NULL()
 * @method static BidProcessingStatusEnum FILLING()
 * @method static BidProcessingStatusEnum DATA_LOADING()
 * @method static BidProcessingStatusEnum WAITING_FOR_BANK()
 * @method static BidProcessingStatusEnum REFILLING()
 * @method static BidProcessingStatusEnum READY_FOR_SIGN()
 * @method static BidProcessingStatusEnum SENT_TO_BANK()
 * @method static BidProcessingStatusEnum REJECTED()
 * @method static BidProcessingStatusEnum WAITING_SIGN_LINK()
 */
class BidProcessingStatusEnum extends Enum implements HasTitle
{
    use WithTitle, ExtendedEnum;

    public const NULL = null;
    public const FILLING = 'FILLING';
    public const DATA_LOADING = 'DATA_LOADING';
    public const WAITING_FOR_BANK = 'WAITING_FOR_BANK';
    public const REFILLING = 'REFILLING';
    public const READY_FOR_SIGN = 'READY_FOR_SIGN';
    public const SENT_TO_BANK = 'SENT_TO_BANK';
    public const REJECTED = 'REJECTED';
    public const WAITING_SIGN_LINK = 'WAITING_SIGN_LINK';

    public static array $titles = [
        self::NULL => 'Не задан',
        self::FILLING => 'Заполнение',
        self::DATA_LOADING => 'Загрузка данных',
        self::WAITING_FOR_BANK => 'Ожидание ответа от банка',
        self::REFILLING => 'Дозаполнить',
        self::READY_FOR_SIGN => 'Готово к подписанию',
        self::SENT_TO_BANK => 'Направлена в банк',
        self::REJECTED => 'Отказ',
        self::WAITING_SIGN_LINK => 'Ожидание получения ссылки на подписание',
    ];
}
