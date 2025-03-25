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
        Schema::create('crm_deal_commissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('deal_id')->comment('ИД сделки');
            $table->foreign('deal_id')->references('id')->on('crm_deals');
            $table->float('budget_company')->nullable()->comment('Бюджет на компанию');
            $table->float('rate')->nullable()->comment('Тариф на банк/портал');
            $table->float('commission')->nullable()->comment('Сумма комиссионного вознаграждения');
            $table->float('budget')->nullable()->comment('Бюджет на нас - "ананас"');
            $table->string('budget_payment_status')->nullable()->comment('Статус оплаты "ананаса"');
            $table->float('income_manager')->nullable()->comment('Доход менеджера');
            $table->float('income_leader')->nullable()->comment('Доход руководителя');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deal_commissions');
    }
};
