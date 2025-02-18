<?php

namespace App\Jobs\Deal;

use App\Crm\Models\CrmDeal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Modules\Imap\Source\ImapSource;

class DealMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private ImapSource|null $source = null;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly CrmDeal $deal,
        private readonly Collection $emails
    )
    {
        $manager = $this->deal->manager;
        if (empty($manager->mailSetting ?? null)) {
            return;
        }
        $this->source = new ImapSource(
            $manager->mailSetting->host,
            $manager->mailSetting->port,
            $manager->email,
            $manager->mailSetting->password
        );
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->source->isOpen()) {
            Log::warning('[DealMailJob] соединение не было установлено');
            return;
        }
        $this->import();
    }

    public function import()
    {
        foreach ($this->emails as $email) {
            $data = $this->source->importByEmail($email);
        }
        $this->source->close();
    }
}
