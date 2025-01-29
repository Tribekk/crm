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
        Schema::table('extended_bids', function (Blueprint $table) {
            $table->dropColumn('verification_passed');
            $table->dropColumn('prof_signed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('extended_bids', function (Blueprint $table) {
            $table->boolean('verification_passed')->default(false)->comment('Верификация пройдена');
            $table->boolean('prof_signed')->default(false)->comment('Профсуждение подписано');
        });
    }
};
