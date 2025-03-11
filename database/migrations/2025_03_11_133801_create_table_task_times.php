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
        Schema::create('task_times', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('task_id');
            $table->foreign('task_id')->references('id')->on('tasks');
            $table->integer('time_spent')->nullable()->comment('Затраченное время всего, сек.');
            $table->integer('working')->nullable()->comment('В рабочее время, сек.');
            $table->integer('out')->nullable()->comment('Вне рабочее время, сек.');
            $table->integer('free')->nullable()->comment('В выходные и праздничные дни, сек.');
            $table->integer('counted')->nullable()->comment('Засчитанное время, сек.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_times');
    }
};
