<?php

declare(strict_types=1);

namespace App\Enums\Bid;

/**
 * Enum BidStateEnum
 */
enum BidStateEnum: string
{
    case CREATED = 'CREATED';
    case SELECT_BANK = 'SELECT_BANK';
    case QUESTIONNAIRE = 'QUESTIONNAIRE';
    case PRESCORE = 'PRESCORE';

    case CONSIDERATION = 'CONSIDERATION';


    case BLOCKED = 'BLOCKED';
}
