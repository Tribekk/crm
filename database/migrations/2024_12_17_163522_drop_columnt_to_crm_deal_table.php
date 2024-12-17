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
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('budget_company');
            $table->dropColumn('budget_agent');
            $table->dropColumn('rate');
            $table->dropColumn('commission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->float('budget_company')->nullable()->comment('Бюджет на компанию');
            $table->float('budget_agent')->nullable()->comment('Бюджет на агента');
            $table->float('rate')->nullable()->comment('Тариф на банк/портал');
            $table->float('commission')->nullable()->comment('Сумма комиссионного вознаграждения');
        });
    }
};
