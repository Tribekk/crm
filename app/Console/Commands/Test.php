<?php

namespace App\Console\Commands;

use App\Source\Telegram\TelegramSource;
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
        TelegramSource::send('223288214', 'hello world!');
    }
}
