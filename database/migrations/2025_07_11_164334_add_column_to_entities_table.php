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
        Schema::table('entities', function (Blueprint $table) {
            $table->string('oksm')->nullable()->comment('Для иностранных компаний: ОКСМ');
            $table->string('country')->nullable()->comment('Для иностранных компаний: страна');
            $table->string('registration_code')->nullable()->comment('Для иностранных компаний: регистрационный код');
            $table->string('registration_agency')->nullable()->comment('Для иностранных компаний: регистратор');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entities', function (Blueprint $table) {
            $table->dropColumn('oksm');
            $table->dropColumn('country');
            $table->dropColumn('registration_code');
            $table->dropColumn('registration_agency');
        });
    }
};
