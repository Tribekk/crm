<?php

use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\TimeSpent\TaskTimeSpentService;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tasks = Task::where('status', '!=', TaskStatus::NEW)
            ->whereHas('executingLogs', function (Builder $query) {
                $query->whereNotNull('finished_at');
            })
            ->get();
        foreach ($tasks as $task) {
            (new TaskTimeSpentService($task))->calculate();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
