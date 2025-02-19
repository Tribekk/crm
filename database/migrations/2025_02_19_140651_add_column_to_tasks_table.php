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
        Schema::table('tasks', function (Blueprint $table) {
            $table->dateTime('planned_start_date')->nullable()->comment('Плановое время взятия задачи в работу');
            $table->dateTime('planned_finish_date')->nullable()->comment('Плановое время взятия закрытия задачи');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('planned_start_date');
            $table->dropColumn('planned_finish_date');
        });
    }
};
