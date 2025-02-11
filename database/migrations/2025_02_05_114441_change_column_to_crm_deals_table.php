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
            $table->uuid('company_id')->nullable()->comment('ИД компании по сделке')->change();
            $table->uuid('customer_id')->nullable()->comment('ИД организации')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->uuid('company_id')->nullable(false)->comment('ИД компании по сделке')->change();
            $table->uuid('customer_id')->nullable(false)->comment('ИД организации')->change();
        });
    }
};
