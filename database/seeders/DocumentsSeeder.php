<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Crm\Models\CrmDealAccountingDocument;
use App\Enums\Document\DocumentTypeEnum;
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
        CrmDealAccountingDocument::truncate();
        DocumentGenerator::truncate();
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::CONTRACT,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::CONTRACT,
            'title' => 'Договор',
            'priority' => 0,
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Договор_ИП_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
            'title' => 'Договор ИП и ФКЦ (РАСШИРЕННЫЙ) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 0,
            'rule_legal_form' => 'ИП',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Договор__ИП_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор ИП и ФКЦ (упрощенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 1,
            'rule_legal_form' => 'ИП',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Договор_ООО_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
            'title' => 'Договор ООО и ФКЦ (РАСШИРЕННЫЙ) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 2,
            'rule_legal_form' => 'ЮЛ',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Договор__ООО_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор ООО и ФКЦ (упрощенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 3,
            'rule_legal_form' => 'ЮЛ',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Договор_с_клиентом_ИП_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор с клиентом ИП и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 4,
            'rule_legal_form' => 'ИП',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Договор_с_клиентом_ООО_и_ФКЦ_с_НДС.docx',
            'title' => 'Договор с клиентом ООО и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 5,
            'rule_legal_form' => 'ЮЛ',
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
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/акт_ООО_и__ФКЦ_упрощенный_с_НДС.docx',
            'title' => 'Акта ООО и ФКЦ (Упрощенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 0,
            'rule_legal_form' => 'ЮЛ',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Акт_ООО_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
            'title' => 'Акт ИП и ФКЦ (Расширенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 1,
            'rule_legal_form' => 'ИП',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/акта_ИП__и__ФКЦ_упрощенный_с_НДС.docx',
            'title' => 'Акт ИП и ФКЦ (Упрощенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 2,
            'rule_legal_form' => 'ИП',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Акт_ООО_и_ФКЦ__РАСШИРЕННЫЙ__с_НДС.docx',
            'title' => 'Акт ООО и ФКЦ (Расширенный) с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 3,
            'rule_legal_form' => 'ЮЛ',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Акт_с_клиентом_ИП_и_ФКЦ_с_НДС.docx',
            'title' => 'Акт с клиентом ИП и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 4,
            'rule_legal_form' => 'ИП',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/Акт_с_клиентом_ООО_и_ФКЦ_с_НДС.docx',
            'title' => 'Акт с клиентом ООО и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 5,
            'rule_legal_form' => 'ЮЛ',
        ]);
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACCOUNT,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::ACCOUNT,
            'title' => 'Счет',
            'priority' => 2,
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/счет_ИП_и_ФКЦ_с_НДС.docx',
            'title' => 'Счет ИП и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 0,
            'rule_legal_form' => 'ИП',
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/шаблон_счет_ООО_и_ФКЦ_с_НДС.docx',
            'title' => 'Счет ООО и ФКЦ с НДС',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 1,
            'rule_legal_form' => 'ЮЛ',
        ]);
        $document = Document::updateOrCreate([
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::INVOICE,
        ], [
            'object' => CrmDealAccountingDocument::class,
            'type' => DocumentTypeEnum::INVOICE,
            'title' => 'Счет-фактура',
            'priority' => 3,
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/invoice.docx',
            'title' => 'Счет-фактура в формате .docx',
            'generator' => CrmDealDocxGenerator::class,
            'extension' => 'docx',
            'priority' => 0,
        ]);
        DocumentGenerator::create([
            'document_id' => $document->id,
            'template' => 'templates/crm-deal-accounting-documents/SCHFDOPPR.xsd',
            'title' => 'Счет-фактура в формате .xml',
            'generator' => InvoiceXmlGenerator::class,
            'extension' => 'xml',
            'priority' => 1,
        ]);
    }
}
