<?php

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
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->boolean('is_budget_empty')->nullable()->comment('Признак: пустой ананас - вычитать комиссию агента необходимо из КВ');
            $table->dropColumn('commission_payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dropColumn('is_budget_empty');
            $table->string('commission_payment_status')->nullable()->comment('Статус оплаты КВ');
        });
    }
};
