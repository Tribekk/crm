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
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->boolean('is_framework_agreement')->nullable()->comment('Признак: рамочный договор');
            $table->string('framework_agreement_number')->nullable()->comment('Номер рамочного договора');
            $table->date('framework_agreement_date')->nullable()->comment('Дата рамочного договора');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('is_framework_agreement');
            $table->dropColumn('framework_agreement_number');
            $table->dropColumn('framework_agreement_date');
        });
    }
};
