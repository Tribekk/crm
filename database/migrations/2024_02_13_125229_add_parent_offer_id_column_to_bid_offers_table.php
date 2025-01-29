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
        Schema::table('bid_offers', function (Blueprint $table) {
            $table->uuid('parent_offer_id')->nullable()->comment('Предложение-родитель для "желаемых" предложений');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bid_offers', function (Blueprint $table) {
            $table->dropColumn('parent_offer_id');
        });
    }
};
