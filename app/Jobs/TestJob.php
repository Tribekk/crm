<?php

namespace App\Jobs;

use App\Crm\Models\CrmCompany;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::debug('NOW: ' . Carbon::now()->format('d.m.Y H:i:s'));
    }

    public function failed(\Exception $e = null)
    {
        Log::error($e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
