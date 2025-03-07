<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources\Document;

use App\Modules\Crm\Models\CrmDealAccountingDocument;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DealAccountingDocumentResource extends JsonResource
{
    public function __construct(
        private readonly CrmDealAccountingDocument $accountingDocument
    )
    {
        parent::__construct($accountingDocument);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->accountingDocument->id,
            'created_at' => $this->accountingDocument->created_at,
            'updated_at' => $this->accountingDocument->updated_at,
            'number' => $this->accountingDocument->number,
            'date' => $this->accountingDocument->date,
            'generator' => $this->accountingDocument->documentGenerator->title,
            'title' => $this->accountingDocument->title,
            'filename' => File::basename(Storage::path($this->accountingDocument->path)),
        ];
    }
}
