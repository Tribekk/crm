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
            $table->string('type')->default('PRODUCTION')->comment('Тип зарплаты: выработка или оклад');
            $table->float('income')->nullable()->comment('Принесенный доход, нарастающим итогом');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personnel_salary', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('income');
        });
    }
};
