<?php

use App\Modules\Tasks\Models\Task;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->uuid('responsible_curator_id')->nullable()->comment('Куратор ответственного по задаче');
            $table->foreign('responsible_curator_id')->references('id')->on('users');
        });

        $tasks = Task::get();
        /** @var Task $task */
        foreach ($tasks as $task) {
            $task->responsible_curator_id = $task->responsibleUser->curator_id ?? null;
            $task->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('responsible_curator_id');
        });
    }
};
