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
        Schema::create('crm_deal_yofin_bids', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('crm_deal_id')->comment('ИД сделки');
            $table->foreign('crm_deal_id')->references('id')->on('crm_deals')->cascadeOnDelete();
            $table->integer('bid_id')->comment('ИД заявки');
            $table->string('link')->comment('Ссылка на заявку');
            $table->float('sum')->comment('Сумма заявки');
            $table->string('inn')->comment('ИНН принципала');
            $table->string('ogrn')->comment('ОГРН принципала');
            $table->string('purchase')->nullable()->comment('Номер закупки');
            $table->date('dateFinish')->comment('Дата окончания');
            $table->integer('product')->comment('Продукт');
            $table->integer('type')->comment('Тип заявки');
            $table->jsonb('response')->nullable()->comment('Ответ при создании заявки');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deal_yofin_bids');
    }
};
