<?php

namespace App\Enums;

use App\Enums\Traits\ExtendedEnum;

/**
 * @method static AccountingTypeEnum PERSONAL()
 * @method static AccountingTypeEnum HEAD_BUH()
 * @method static AccountingTypeEnum THIRD_PARTY_COMPANY()
 * @method static AccountingTypeEnum THIRD_PARTY_PERSONAL()
 */
class AccountingTypeEnum extends AbstractEnum
{
    use ExtendedEnum;
    
    public const PERSONAL = 'PERSONAL';
    public const HEAD_BUH = 'HEAD_BUH';
    public const THIRD_PARTY_COMPANY = 'THIRD_PARTY_COMPANY';
    public const THIRD_PARTY_PERSONAL = 'THIRD_PARTY_PERSONAL';
    
    /**
     * @var array|string[]
     */
    protected static array $texts = [
        self::PERSONAL => 'Единоличный исполнительный орган ведет бухгалтерский учет лично',
        self::HEAD_BUH => 'Бухгалтерский учет ведется главным бухгалтером / бухгалтерской службой',
        self::THIRD_PARTY_COMPANY => 'Ведение бухгалтерского учета передано на договорных началах специализированной организации (аудиторской фирме)',
        self::THIRD_PARTY_PERSONAL => 'Ведение бухгалтерского учета передано на договорных началах бухгалтеру-специалисту (индивидуальному аудитору)',
    ];
    
}
