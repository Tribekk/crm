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
        Schema::table('users', function (Blueprint $table) {
            $table->string('sipuni_name')->nullable()->comment('Имя сотрудника в SIPUNI');
            $table->string('sipuni_short_number')->nullable()->comment('Короткий номер сотрудника в SIPUNI');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('sipuni_name');
            $table->dropColumn('sipuni_short_number');
        });
    }
};
