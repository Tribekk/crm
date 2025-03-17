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
        Schema::create('personnel_timesheet', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->uuid('user_id')->comment('Пользователь');
            $table->foreign('user_id')->references('id')->on('users');
            $table->date('date')->comment('Дата');
            $table->string('type')->comment('Тип');
            $table->integer('hours')->nullable()->comment('Количество рабочих часов');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_timesheet');
    }
};
