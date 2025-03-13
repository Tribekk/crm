<?php

namespace App\Console\Commands;

use App\Jobs\Task\StartAfterLunchJob;
use App\Modules\Tasks\Models\Task;
use Illuminate\Console\Command;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test-case';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $id = '9e6baf59-0d86-43f5-9304-1dd30de7a3f2';
        /** @var Task $task */
        $task = Task::find($id);
        StartAfterLunchJob::dispatch($task);
//        $job = (new StartAfterLunchJob($task))
//            ->delay(Carbon::now()->addSeconds(Config::get('work-process.lunch-duration')));
//        dispatch($job);
    }
}
