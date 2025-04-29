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
            $table->float('income_start')->nullable()->comment('Принесенный суммарный доход на 01.01.2025');
            $table->float('step_start')->nullable()->comment('Кол-во выполненных "планов" на 01.01.2025');
            $table->float('income_12_24')->nullable()->comment('Принесенный доход в декабре 2024');
            $table->float('income_11_24')->nullable()->comment('Принесенный доход в ноябре 2024');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('income_start');
            $table->dropColumn('step_start');
            $table->dropColumn('income_12_24');
            $table->dropColumn('income_11_24');
        });
    }
};
