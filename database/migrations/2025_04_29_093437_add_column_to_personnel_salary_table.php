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
        Schema::table('personnel_salary', function (Blueprint $table) {
            $table->float('income')->nullable()->comment('Принесенный за период доход')->change();
            $table->float('income_sum')->nullable()->comment('Принесенный доход нарастающим итогом');
            $table->integer('step')->nullable()->comment('Ступень, в зависимости от суммарного дохода');
            $table->float('income_avg')->nullable()->comment('Средний доход за 3 месяца');
            $table->float('full_time_salary')->nullable()->comment('Полная фиксированная ставка');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personnel_salary', function (Blueprint $table) {
            $table->dropColumn('income_sum');
            $table->dropColumn('step');
            $table->dropColumn('income_avg');
            $table->dropColumn('full_time_salary');
        });
    }
};
