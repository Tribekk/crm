<?php

namespace App\Jobs;

use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Opekunov\Centrifugo\Centrifugo;
use Throwable;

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
        Log::debug('[TestJob] START', [
            Config::get('broadcasting.connections.centrifugo')
        ]);

        try {
            $centrifugo = new Centrifugo();
            $centrifugo->publish("fkc:deal-9ea1e5ac-016b-429a-8806-b78fe33b0413", [
                'action' => 'deal/loadDealMails',
                'data' => '9ea1e5ac-016b-429a-8806-b78fe33b0413',
            ]);
            Log::debug("Отправлен ws: fkc:deal-9ea1e5ac-016b-429a-8806-b78fe33b0413" . PHP_EOL);
        } catch (Throwable $exception) {
            Log::error("Ошибка отправки ws: fkc:deal-9ea1e5ac-016b-429a-8806-b78fe33b0413" . PHP_EOL . $exception->getMessage(), [
                'exception' => $exception
            ]);
        }
        Log::debug('[TestJob] FINISH');
    }

    public function failed(Exception $e = null)
    {
        Log::error('[TestJob] FAILED: ' . $e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
