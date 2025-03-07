<?php

namespace App\Modules\Crm\Modules\Deal\Repository\Dto;

class AccountingDocumentDto
{
    public string|null $documentGeneratorId = null;
    public int|null $number = null;

    public function __construct(
        public string $dealId,
        public string $documentId,
        public string $path = ''
    )
    {
    }
}
