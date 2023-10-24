<?php

namespace App\Service\Bid\PackageOfDocuments\Questionnaire\Banks;

use App\Enums\AbstractEnum;

/**
 * Class EnumBankQuestionnaireDocument
 *
 * @method static EnumBankQuestionnaireDocument CONSENT_PERSONAL_DATA() Согласие на обработку КИ для банка ПСБ
 *
 * @method static EnumBankQuestionnaireDocument from($value)
 */
class EnumBankQuestionnaireDocument extends AbstractEnum
{
    /** @var string CONSENT_PERSONAL_DATA Согласие на обработку КИ для банка ПСБ */
    private const CONSENT_PERSONAL_DATA = 'consent_personal_data';
}
