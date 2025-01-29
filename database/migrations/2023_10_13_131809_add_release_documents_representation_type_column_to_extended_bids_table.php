<?php

use App\Enums\ReleaseDocumentsRepresentationTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('extended_bids', function (Blueprint $table) {
            $table->enum('release_documents_representation_type', ReleaseDocumentsRepresentationTypeEnum::toArray())->nullable()->comment('В каком виде должны быть предоставлены финальные документы');
            $table->text('arbitrage_location')->nullable()->comment('Место рассмотрения споров (арбитраж) по гарантии');
            $table->json('currencies_list')->default('[]')->comment('Список валют');
            $table->string('purchase_lot')->nullable()->comment('Номер лота');
            $table->text('contract_url')->nullable()->comment('Ссылка на контракт в сети интернет');
            $table->boolean('is_benefit_of_another_person')->default(false)->comment('Действует ли клиент к выгоде другого лица на основании агентского договора, договоров поручения, комиссии и доверительного управления');
            $table->boolean('is_one_and_a_half_warranty')->default(false)->comment('Полуторная гарантия (поле для сбера)');
            $table->string('legal_representative_type')->nullable()->comment('Тип представителя юридического лица');
            $table->string('representative_position')->nullable()->comment('Должность представителя');
            $table->json('representative_employer_address')->default('{}')->comment('Адрес работодателя представителя');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('extended_bids', function (Blueprint $table) {
            $table->dropColumn('release_documents_representation_type');
            $table->dropColumn('arbitrage_location');
            $table->dropColumn('currencies_list');
            $table->dropColumn('purchase_lot');
            $table->dropColumn('contract_url');
            $table->dropColumn('is_benefit_of_another_person');
            $table->dropColumn('is_one_and_a_half_warranty');
            $table->dropColumn('legal_representative_type');
            $table->dropColumn('representative_position');
            $table->dropColumn('representative_employer_address');
        });
    }
};
