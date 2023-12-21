<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static ClientPageEnum QUESTIONNAIRE_PAGE()
 * @method static ClientPageEnum OFFER_PAGE()
 * @method static ClientPageEnum DISCUSSION_PAGE()
 */
class ClientPageEnum extends Enum
{
    public const QUESTIONNAIRE_PAGE = 'client-bid-new-documents';
    public const OFFER_PAGE = 'client-bid-new-offer';
    public const DISCUSSION_PAGE = 'client-bid-new-discussions';
}
