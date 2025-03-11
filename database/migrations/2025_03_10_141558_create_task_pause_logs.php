<?php

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskPauseLog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_pause_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('task_id');
            $table->uuid('user_id');
            $table->dateTime('started_at')->comment('Дата и время постановки на паузу');
            $table->dateTime('finished_at')->nullable()->comment('Дата и время снятия с паузы');
            $table->foreign('task_id')->references('id')->on('tasks');
            $table->foreign('user_id')->references('id')->on('users');
        });
        $tasks = Task::where('status', 'PAUSE')->get();
        /** @var Task $task */
        foreach ($tasks as $task) {
            $log = $task->logs()->whereRaw("content::jsonb->'new'->'status' = 'PAUSE'")
                ->orderByDesc('created_at')
                ->first();
            if (!$log) {
                Log::error('Для задачи не нашли записи в логе ' . $task->id);
                continue;
            }
            $log = new TaskPauseLog();
            $log->started_at = $log->created_at;
            $log->task_id = $task->id;
            $log->user_id = $task->responsible_id;
            $log->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_pause_logs');
    }
};
