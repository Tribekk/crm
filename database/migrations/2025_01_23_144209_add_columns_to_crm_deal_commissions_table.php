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
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->float('vat')->nullable()->comment('НДС, %');
            $table->float('vat_sum')->nullable()->comment('НДС, руб.');
            $table->float('price')->nullable()->comment('Стоимость услуг, без учета НДС');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dropColumn('vat');
            $table->dropColumn('vat_sum');
            $table->dropColumn('price');
        });
    }
};
