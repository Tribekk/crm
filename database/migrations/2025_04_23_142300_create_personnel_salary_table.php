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
        Schema::create('personnel_salary', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->comment('Пользователь');
            $table->foreign('user_id')->references('id')->on('users');
            $table->date('period')->comment('Период');
            $table->float('salary')->nullable()->comment('Зарплата');
            $table->float('advance')->nullable()->comment('Аванс');
            $table->date('advance_paid_for')->nullable()->comment('Дата выплаты аванса');
            $table->float('official_salary')->nullable()->comment('Официальная зарплата');
            $table->float('balance')->nullable()->comment('Остаток');
            $table->float('paid')->nullable()->comment('Выплачено');
            $table->date('paid_for')->nullable()->comment('Дата выплаты');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_salary');
    }
};
