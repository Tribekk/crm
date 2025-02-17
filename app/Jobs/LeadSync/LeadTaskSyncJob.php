<?php

namespace App\Jobs\LeadSync;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Dto\LeadDto;
use Modules\AmoCrmSync\LeadCommentSyncService;
use Modules\AmoCrmSync\LeadTaskSyncService;

class LeadTaskSyncJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly LeadDto $dto)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        (new LeadTaskSyncService($this->dto->amo_crm_id))->start();
    }

    public function failed(Exception $e = null): void
    {
        Log::error($e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
