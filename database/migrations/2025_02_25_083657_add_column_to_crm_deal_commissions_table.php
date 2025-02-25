<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dateTime('budget_paid_for')->nullable()->comment('Дата оплаты ананаса');
        });
        DB::update("UPDATE crm_deal_commissions SET budget_paid_for = updated_at WHERE budget_payment_status = 'PAID'");
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dropColumn('budget_payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->string('budget_payment_status')->nullable()->comment('Статус оплаты "ананаса"');
        });
        DB::update("UPDATE crm_deal_commissions SET budget_payment_status = true WHERE budget_paid_for IS NOT NULL");
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dropColumn('budget_paid_for');
        });
    }
};
