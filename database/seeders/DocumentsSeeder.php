<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Crm\Models\CrmDealAccountingDocument;
use App\Enums\DocumentTypeEnum;
use App\Models\Document;
use App\Models\DocumentGenerator;
use Illuminate\Database\Seeder;
use Modules\DocumentGenerator\CrmDeal\CrmDealDocxGenerator;
use Modules\DocumentGenerator\CrmDeal\InvoiceXmlGenerator;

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
            'title' => 'Договор',
            'priority' => 0,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => 'templates/Договор_ИП_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
        ], [
            'document_id' => $document->id,
            'template' => 'templates/Договор_ИП_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
            'title' => 'Договор ИП и ФКЦ (РАСШИРЕННЫЙ) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 0,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => 'templates/Договор__ИП_и_ФКЦ_с_НДС.docx',
        ], [
            'document_id' => $document->id,
            'template' => 'templates/Договор__ИП_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор ИП и ФКЦ (упрощенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 1,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => 'templates/Договор_ООО_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
        ], [
            'document_id' => $document->id,
            'template' => 'templates/Договор_ООО_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
            'title' => 'Договор ООО и ФКЦ (РАСШИРЕННЫЙ) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 2,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => 'templates/Договор__ООО_и_ФКЦ_с_НДС.docx',
        ], [
            'document_id' => $document->id,
            'template' => 'templates/Договор__ООО_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор ООО и ФКЦ (упрощенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 3,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => 'templates/Договор_с_клиентом_ИП_и_ФКЦ_с_НДС.docx',
        ], [
            'document_id' => $document->id,
            'template' => 'templates/Договор_с_клиентом_ИП_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор с клиентом ИП и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 4,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => 'templates/Договор_с_клиентом_ООО_и_ФКЦ_с_НДС.docx',
        ], [
            'document_id' => $document->id,
            'template' => 'templates/Договор_с_клиентом_ООО_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор с клиентом ООО и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 5,
        ]);
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACT,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACT,
            'title' => 'Акт',
            'priority' => 1,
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
            'title' => 'Счет',
            'priority' => 2,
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
            'title' => 'Счет-фактура',
            'priority' => 3,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => 'templates/invoice.docx',
        ], [
            'document_id' => $document->id,
            'template' => 'templates/invoice.docx',
            'title' => 'Счет-фактура в формате .docx',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 0,
        ]);
        DocumentGenerator::updateOrCreate([
            'document_id' => $document->id,
            'template' => null,
        ], [
            'document_id' => $document->id,
            'template' => null,
            'title' => 'Счет-фактура в формате .xml',
            'generator' => InvoiceXmlGenerator::class,
            'extension' => 'xml',
            'priority' => 1,
        ]);
    }
}
