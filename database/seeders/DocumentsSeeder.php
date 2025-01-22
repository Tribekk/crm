<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Crm\Models\CrmDealAccountingDocument;
use App\Enums\DocumentTypeEnum;
use App\Models\Document;
use App\Models\DocumentGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Modules\DocumentGenerator\CrmDealInvoiceDocxGenerator;

class DocumentsSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::CONTRACT,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::CONTRACT,
            'title' => 'Договор'
        ]);
//        DocumentGenerator::create([
//            'document_id' => $document->id,
//            'template' => Storage::disk('local')->path('templates/contract.docx'),
//            'title' => 'Договор ООО и ФКЦ (РАСШИРЕННЫЙ) с НДС',
//        ]);
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACT,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACT,
            'title' => 'Акт'
        ]);
//        DocumentGenerator::create([
//            'document_id' => $document->id,
//            'template' => Storage::disk('local')->path('templates/act.docx'),
//            'title' => 'Акт ООО и ФКЦ (РАСШИРЕННЫЙ) с НДС',
//        ]);
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACCOUNT,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACCOUNT,
            'title' => 'Счет'
        ]);
//        DocumentGenerator::create([
//            'document_id' => $document->id,
//            'template' => Storage::disk('local')->path('templates/account.docx'),
//            'title' => 'Акт ООО и ФКЦ с НДС',
//        ]);
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::INVOICE,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::INVOICE,
            'title' => 'Счет-фактура'
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => Storage::disk('local')->path('templates/invoice.docx'),
            'generator' => CrmDealInvoiceDocxGenerator::class,
        ], [
            'document_id' => $document->id,
            'template' => Storage::disk('local')->path('templates/invoice.docx'),
            'title' => 'Счет-фактура в формате .docx',
            'generator' => CrmDealInvoiceDocxGenerator::class,
        ]);
    }
}
