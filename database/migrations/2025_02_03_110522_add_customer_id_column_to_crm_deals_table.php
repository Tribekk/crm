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
            $table->string('customer_type')->default('CLIENT')->comment('Тип клиента');
            $table->uuid('customer_id')->nullable()->comment('ИД организации');
            $table->foreign('customer_id')->references('id')->on('entities');
        });
        DB::update("UPDATE crm_deals
            SET customer_id = crm_companies.entity_id
            FROM crm_companies
            WHERE crm_companies.id = crm_deals.company_id");
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->uuid('customer_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('customer_id');
            $table->dropColumn('customer_type');
        });
    }
};
