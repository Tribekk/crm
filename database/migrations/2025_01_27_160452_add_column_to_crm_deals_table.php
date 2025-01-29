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
            $table->date('warranty_end_date')->nullable()->comment('Срок продукта');
            $table->uuid('beneficiary_id')->nullable()->comment('Бенефициар по закупке');
            $table->foreign('beneficiary_id')->references('id')->on('entities');
            $table->string('procurement_object')->nullable()->comment('Объект закупки');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('warranty_end_date');
            $table->dropColumn('beneficiary_id');
            $table->dropColumn('procurement_object');
        });
    }
};
