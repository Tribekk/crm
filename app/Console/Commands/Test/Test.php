<?php

namespace App\Console\Commands\Test;

use App\Models\User;
use App\Modules\Personnel\Services\ProductionCalendarService;
use App\Modules\Personnel\Services\TimeSheetService;
use Carbon\Carbon;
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

    }
}
