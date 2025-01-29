<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static SignatureValidationStatusEnum VALID()
 * @method static SignatureValidationStatusEnum NOT_VALID()
 * @method static SignatureValidationStatusEnum NOT_CHECKED()
 */
class SignatureValidationStatusEnum extends Enum
{
    public const VALID = 'VALID';
    public const NOT_VALID = 'NOT_VALID';
    public const NOT_CHECKED = 'NOT_CHECKED';

    /**
     * @param bool $value
     *
     * @return SignatureValidationStatusEnum
     */
    public static function fromBoolean(bool $value): SignatureValidationStatusEnum
    {
        if ($value === true) {
            return self::VALID();
        }

        return self::NOT_VALID();
    }
}
