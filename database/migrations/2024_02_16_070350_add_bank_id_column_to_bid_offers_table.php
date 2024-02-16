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
        Schema::table('bid_offers', function (Blueprint $table) {
            $table->string('bank_id')->nullable()->comment('ИД банка из справочника');
            $table->dropColumn('bank');
            $table->string('desired_bank_id')->nullable()->comment('ИД желаемого банка из справочника');
            $table->dropColumn('desired_bank');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bid_offers', function (Blueprint $table) {
            $table->dropColumn('bank_id');
            $table->string('bank')->nullable()->comment('Банк');
            $table->dropColumn('desired_bank_id');
            $table->string('desired_bank')->nullable()->comment('Желаемый банк');
        });
    }
};
