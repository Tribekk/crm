<?php

namespace App\Enums\Documents;

use MyCLabs\Enum\Enum;

/**
 * Тип документа
 *
 * @method static  DocumentTypeEnum QUESTIONNAIRE()
 * @method static  DocumentTypeEnum OFFER()
 * @method static  DocumentTypeEnum ISSUE()
 *
 * @package App\Enums
 */
class DocumentTypeEnum extends Enum
{
    /** @var string Анкета */
    private const QUESTIONNAIRE = 'questionnaire';

    /** @var string Предложение */
    private const OFFER = 'offer';

    /** @var string Выдача */
    private const ISSUE = 'issue';
}
