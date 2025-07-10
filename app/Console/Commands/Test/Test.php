<?php

namespace App\Console\Commands\Test;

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
        $source = new EgrulItsoftRuSource();
        // $company = $source->search("9731094770");
        $company = $source->search("7840379186");
        dd($company);
    }
}
