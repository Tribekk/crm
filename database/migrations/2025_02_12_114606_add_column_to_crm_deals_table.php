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
            $table->string('purchase_link')->nullable()->comment('Ссылка на закупку');
            $table->string('purchase_contract_number')->nullable()->comment('Номер договора');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('purchase_link');
            $table->dropColumn('purchase_contract_number');
        });
    }
};
