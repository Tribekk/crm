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

    protected ?array $config = null;

    /**
     * Create a new job instance.
     */
    public function __construct(array $config = null)
    {
        $this->config = $config;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::debug('[TestJob] START', [
            $this->config
        ]);

        try {
            $centrifugo = new Centrifugo($this->config);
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
