<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('message')->nullable()->comment('Сообщение');
            $table->string('status')->comment('Текущий статус');
            $table->string('previous_status')->nullable()->comment('Предыдущий статус');
            $table->uuid('task_id')->comment('Идентификатор задачи');
            $table->uuid('user_id')->comment('Пользователь сменивший статус');
            $table->datetime('created_at')->default(DB::raw('NOW()'));

            $table->foreign('task_id')->references('id')->on('tasks');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_logs');
    }
};
