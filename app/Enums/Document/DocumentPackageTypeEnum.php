<?php

declare(strict_types=1);

namespace App\Enums\Document;

/**
 * Enum DocumentPackageTypeEnum
 *
 * @package App\Enum\Document
 */
enum DocumentPackageTypeEnum: string
{
    /** Документы Анкеты */
    case QUESTIONNAIRE = 'questionnaire';

    /** Документы предложения */
    case OFFER = 'offer';

    /** Документы выдачи */
    case ISSUE = 'issue';
}
