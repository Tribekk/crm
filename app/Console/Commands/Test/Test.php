<?php

namespace App\Console\Commands\Test;

use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\TasksService;
use App\Source\EgrulItsoftRu\EgrulItsoftRuSource;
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
        $task = Task::first();

    }
}
