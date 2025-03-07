<?php

namespace App\Modules\Crm\Modules\Deal\Service\Document;

use App\Modules\Crm\Models\CrmDeal;

readonly class DealAccountingDocumentHelper
{
    /**
     * @param CrmDeal     $deal
     * @param string|null $filename
     *
     * @return string
     */
    public static function getDocumentLocation(CrmDeal $deal, ?string $filename = null): string
    {
        return $filename
            ? "deals/{$deal->id}/accounting-documents/{$filename}"
            : "deals/{$deal->id}/accounting-documents";
    }
}
