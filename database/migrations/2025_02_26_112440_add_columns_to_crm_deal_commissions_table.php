<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->float('income_by_budget')->nullable()->comment('Доход от бюджета');
            $table->float('income_manager_by_budget')->nullable()->comment('Доход менеджера от бюджета');
            $table->float('income_leader_by_budget')->nullable()->comment('Доход руководителя от бюджета');
            $table->float('net_income_by_budget')->nullable()->comment('Чистый доход от бюджета');
            $table->float('income_by_commission')->nullable()->comment('Доход от комиссии');
            $table->float('income_manager_by_commission')->nullable()->comment('Доход менеджера от комиссии');
            $table->float('income_leader_by_commission')->nullable()->comment('Доход руководителя от комиссии');
            $table->float('net_income_by_commission')->nullable()->comment('Чистый доход  от комиссии');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dropColumn('income_by_budget');
            $table->dropColumn('income_manager_by_budget');
            $table->dropColumn('income_leader_by_budget');
            $table->dropColumn('net_income_by_budget');
            $table->dropColumn('income_by_commission');
            $table->dropColumn('income_manager_by_commission');
            $table->dropColumn('income_leader_by_commission');
            $table->dropColumn('net_income_by_commission');
        });
    }
};
