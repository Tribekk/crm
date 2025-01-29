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
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->string('issued_channel')->nullable()->comment('Канал выдачи');
            $table->string('issued_bank')->nullable()->comment('Банк выдачи');
            $table->string('issued_portal')->nullable()->comment('Портал выдачи');
            $table->string('profile_type')->nullable()->comment('ЛК выдачи');
            $table->float('rate')->nullable()->comment('Тариф на банк/портал');
            $table->float('commission')->nullable()->comment('Сумма комиссионного вознаграждения');
            $table->float('income')->nullable()->comment('Доход');
            $table->float('company_income')->nullable()->comment('Доходы компании');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('issued_channel');
            $table->dropColumn('issued_bank');
            $table->dropColumn('issued_portal');
            $table->dropColumn('profile_type');
            $table->dropColumn('rate');
            $table->dropColumn('commission');
            $table->dropColumn('income');
            $table->dropColumn('company_income');
        });
    }
};
