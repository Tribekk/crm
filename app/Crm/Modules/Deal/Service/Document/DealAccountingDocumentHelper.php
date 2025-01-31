<?php

namespace App\Crm\Modules\Deal\Service\Document;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;
use App\Crm\Modules\Deal\Repository\Dto\AccountingDocumentDto;
use App\Enums\Document\DocumentGeneratorMethodEnum;
use App\Models\DocumentGenerator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\DocumentGenerator\AbstractGenerator;
use Throwable;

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
