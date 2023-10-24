<?php

namespace App\Enums;

/**
 * @method static BidTagsEnum INSURANCE_REQUIRED() - Требуется страховка
 * @method static BidTagsEnum RETURNED_TO_REWORK() - Была доработка
 * @method static BidTagsEnum DECLINED_OVER_10_MILLION() - Отказ банка для заявки с суммой заявки >= 10 млн.
 * @method static BidTagsEnum APPROVED() - Одобренная
 * @method static BidTagsEnum MULTI_BANK() - Групповая мульти-банк заявка
 * @method static BidTagsEnum MULTI_BANK_MASTER_BID() - Мастер-заявка для мультибанк группы
 */
class BidTagsEnum extends AbstractEnum
{
    public const INSURANCE_REQUIRED = 'INSURANCE_REQUIRED';
    public const RETURNED_TO_REWORK = 'RETURNED_TO_REWORK';
    public const DECLINED_OVER_10_MILLION = 'DECLINED_OVER_10_MILLION';
    public const APPROVED = 'APPROVED';
    public const MULTI_BANK = 'MULTI_BANK';
    public const MULTI_BANK_MASTER_BID = 'MULTI_BANK_MASTER_BID';

    /**
     * @var array
     */
    protected static array $texts = [
        self::INSURANCE_REQUIRED => 'Требуется страховка',
        self::RETURNED_TO_REWORK => 'Была в доработке',
        self::DECLINED_OVER_10_MILLION => 'Отказ при сумме заявки >= 10 млн.',
        self::APPROVED => 'Одобренная',
        self::MULTI_BANK => 'Групповая мульти-банк заявка',
        self::MULTI_BANK_MASTER_BID => 'Мастер-заявка для мультибанк группы',
    ];
}
