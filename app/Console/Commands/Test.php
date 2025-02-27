<?php

namespace App\Console\Commands;

use App\Source\Telegram\TelegramSource;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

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
        /** @var Carbon|null $lastRequestDateTime */
        $lastRequestDateTime = Cache::get('AMO_LAST_REQUEST');
        Cache::put('AMO_LAST_REQUEST', Carbon::now());
        dd($lastRequestDateTime->diffInSeconds(Carbon::now()));
    }
}
