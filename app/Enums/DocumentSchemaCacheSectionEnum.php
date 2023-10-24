<?php

namespace App\Enums;

/**
 * @method static AccountingTypeEnum QUESTIONNAIRE_DOCUMENTS()
 * @method static AccountingTypeEnum OFFER_DOCUMENTS()
 * @method static AccountingTypeEnum ISSUE_DOCUMENTS()
 */
class DocumentSchemaCacheSectionEnum extends AbstractEnum
{
    public const QUESTIONNAIRE_DOCUMENTS = 'anketaDocuments';
    public const OFFER_DOCUMENTS = 'offerDocuments';
    public const ISSUE_DOCUMENTS = 'issueDocuments';
}