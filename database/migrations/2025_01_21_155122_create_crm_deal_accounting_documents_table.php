<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('crm_deal_accounting_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('crm_deal_id')->comment('Сделка');
            $table->uuid('document_id')->comment('Документ');
            $table->uuid('document_generator_id')->nullable()->comment('Генератор документа');
            $table->string('path')->comment('Пусть к документу');
            $table->uuid('creator_user_id')->nullable()->comment('Пользователь, загрузивший/сгенерировавший документ');
            $table->foreign('crm_deal_id')->references('id')->on('crm_deals');
            $table->foreign('document_id')->references('id')->on('documents');
            $table->foreign('document_generator_id')->references('id')->on('document_generators');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deal_accounting_documents');
    }
};
