<?php

use App\Models\Documents\DocumentPackage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $documentPackages = [
            [
                'type' => 'questionnaire',
                'name' => 'doc_bug_year_report',
                'title' => 'Бухгалтерская отчетность по Ф1 и Ф2 за прошедший календарный год',
                'description' => 'С квитанцией ИФНС о приеме',
                'is_required' => true,
                'conditions_write' => json_decode('[{"rule":"users","value":["agent"],"order":0,"operator":1},{"rule":"status","value":[2,13],"order":1,"operator":0}]'),
                'sort' => 0,
            ],
            [
                'type' => 'questionnaire',
                'name' => 'doc_client_buh_report',
                'title' => 'Бухгалтерская отчетность по Ф1 и Ф2 за последний завершенный квартал текущего года',
                'description' => 'Заверенная печатью и подписью руководителя',
                'is_required' => true,
                'conditions_write' => json_decode('[{"rule":"users","value":["agent"],"order":0,"operator":1},{"rule":"status","value":[2,13],"order":1,"operator":0}]'),
                'sort' => 1,
            ],
            [
                'type' => 'issue',
                'name' => 'doc_extract_file',
                'title' => 'Выписка',
                'is_required' => true,
                'conditions_write' => json_decode('[{"rule":"users","value":["employee"],"order":0,"operator":1},{"rule":"status","value":[4,6,20],"order":1,"operator":0}]'),
                'sort' => 5,
            ],
            [
                'type' => 'questionnaire',
                'name' => 'doc_register_existing_contracts',
                'title' => 'Реестр Контрактов за последние 3 завершенных календарных года отчетность по Ф1 и Ф2 за прошедший календарный год',
                'is_required' => true,
                'conditions_write' => json_decode('[{"rule":"users","value":["agent"],"order":0,"operator":1},{"rule":"status","value":[2,13],"order":1,"operator":0}]'),
                'sort' => 2,
            ],
            [
                'type' => 'issue',
                'name' => 'bg_warranty_file',
                'title' => 'Скан гарантии',
                'is_required' => true,
                'conditions_write' => json_decode('[{"rule":"users","value":["employee"],"order":0,"operator":1},{"rule":"status","value":[4,6,20],"order":1,"operator":0}]'),
                'sort' => 6,
            ],
            [
                'type' => 'offer',
                'name' => 'doc_bg_project',
                'title' => 'Проект',
                'is_required' => true,
                'conditions_write' => json_decode('[{"rule":"users","value":["employee"],"order":0,"operator":1},{"rule":"status","value":[4,20],"order":1,"operator":0}]'),
                'sort' => 4,
            ],
            [
                'type' => 'offer',
                'name' => 'doc_bg_notification',
                'title' => 'Счет',
                'is_required' => true,
                'conditions_write' => json_decode('[{"rule":"users","value":["employee"],"order":0,"operator":1},{"rule":"status","value":[4,20],"order":1,"operator":0}]'),
                'sort' => 3,
            ],
        ];
        foreach ($documentPackages as $documentPackage) {
            DocumentPackage::updateOrCreate([
                'name' => $documentPackage['name']
            ], $documentPackage);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
