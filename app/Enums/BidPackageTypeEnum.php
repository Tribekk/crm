<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static BidPackageTypeEnum QUESTIONNAIRE()
 * @method static BidPackageTypeEnum OFFER()
 * @method static BidPackageTypeEnum ISSUE()
 */
class BidPackageTypeEnum extends Enum
{
    public const QUESTIONNAIRE = 'QUESTIONNAIRE';
    public const OFFER = 'OFFER';
    public const ISSUE = 'ISSUE';
}