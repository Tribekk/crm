<?php

use App\Modules\Tasks\Enums\TaskStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_status_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('task_id');
            $table->uuid('user_id')->nullable();
            $table->dateTime('started_at')->comment('Дата и время установки статуса');
            $table->dateTime('finished_at')->nullable()->comment('Дата и время изменения статуса');
            $table->foreign('task_id')->references('id')->on('tasks');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('status')->comment('Статус');
        });
        $logs = DB::select('SELECT * FROM task_check_logs');
        foreach ($logs as $log) {
            DB::insert("INSERT INTO task_status_logs VALUES(?, ?, ?, ?, ?, ?)", [
                Uuid::uuid7()->toString(),
                $log->task_id,
                $log->user_id,
                $log->started_at,
                $log->finished_at,
                TaskStatus::CHECK->value
            ]);
        }
        $logs = DB::select('SELECT * FROM task_lunch_logs');
        foreach ($logs as $log) {
            DB::insert("INSERT INTO task_status_logs VALUES(?, ?, ?, ?, ?, ?)", [
                Uuid::uuid7()->toString(),
                $log->task_id,
                $log->user_id,
                $log->started_at,
                $log->finished_at,
                TaskStatus::LUNCH->value
            ]);
        }
        $logs = DB::select('SELECT * FROM task_pause_logs');
        foreach ($logs as $log) {
            DB::insert("INSERT INTO task_status_logs VALUES(?, ?, ?, ?, ?, ?)", [
                Uuid::uuid7()->toString(),
                $log->task_id,
                $log->user_id,
                $log->started_at,
                $log->finished_at,
                TaskStatus::PAUSED->value
            ]);
        }
        $logs = DB::select('SELECT * FROM task_work_logs');
        foreach ($logs as $log) {
            DB::insert("INSERT INTO task_status_logs VALUES(?, ?, ?, ?, ?, ?)", [
                Uuid::uuid7()->toString(),
                $log->task_id,
                $log->user_id,
                $log->started_at,
                $log->finished_at,
                TaskStatus::EXECUTING->value
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_status_logs');
    }
};
