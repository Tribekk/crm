<?php

use App\Enum\Document\DocumentPackageTypeEnum;
use App\Enums\Documents\DocumentTypeEnum;
use App\Models\Documents\DocumentPackage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DocumentPackage::create([
            'type' => DocumentPackageTypeEnum::QUESTIONNAIRE,
            'name' => 'doc_bug_year_report',
            'title' => 'Бухгалтерская отчетность по Ф1 и Ф2 за прошедший календарный год',
            'description' => 'С квитанцией ИФНС о приеме',
            'sort' => 0,
        ]);
        DocumentPackage::create([
            'type' => DocumentPackageTypeEnum::QUESTIONNAIRE,
            'name' => 'doc_client_buh_report',
            'title' => 'Бухгалтерская отчетность по Ф1 и Ф2 за последний завершенный квартал текущего года',
            'description' => 'Заверенная печатью и подписью руководителя',
            'sort' => 1,
        ]);
        DocumentPackage::create([
            'type' => DocumentPackageTypeEnum::QUESTIONNAIRE,
            'name' => 'doc_register_existing_contracts',
            'title' => 'Реестр Контрактов за последние 3 завершенных календарных года',
            'sort' => 2,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
