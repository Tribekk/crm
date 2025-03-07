<?php

namespace App\Modules\Crm\Modules\Document\Http\Resources;

use App\Modules\Crm\Models\CrmDealAccountingDocument;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AccountingDocumentResource extends JsonResource
{
    public function __construct(
        private readonly CrmDealAccountingDocument $accountingDocument,
    )
    {
        parent::__construct($accountingDocument);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->accountingDocument->id,
            'createdAt' => $this->accountingDocument->created_at,
            'updatedAt' => $this->accountingDocument->updated_at,
            'number' => $this->accountingDocument->number,
            'date' => $this->accountingDocument->date,
            'creatorFio' => $this->accountingDocument->creator->fio ?? null,
            'document' => $this->accountingDocument->document->title,
            'generator' => $this->accountingDocument->documentGenerator->title,
            'filename' => File::basename(Storage::path($this->accountingDocument->path)),
            'organizationShortName' => $this->accountingDocument->deal->organization->entity->short_name ?? null,
            'dealId' => $this->accountingDocument->deal->id,
            'dealTitle' => $this->accountingDocument->deal->title,
        ];
    }
}
