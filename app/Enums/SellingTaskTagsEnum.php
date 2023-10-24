<?php

namespace App\Enums;

/**
 * @method static BidTagsEnum ALTERNATIVE() - Связана с альтернативным банкам
 */
class SellingTaskTagsEnum extends AbstractEnum
{
    public const ALTERNATIVE = 'ALTERNATIVE';

    /**
     * @var array
     */
    protected static array $texts = [
        self::ALTERNATIVE => 'Связана с альтернативным банкам',
    ];
}
