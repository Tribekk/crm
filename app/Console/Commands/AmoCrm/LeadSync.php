<?php

namespace App\Console\Commands\AmoCrm;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\AmoCrmSync\DeletedLeadSyncService;
use Modules\AmoCrmSync\LeadSyncService;

/**
 * Class LeadSync
 *
 * @package App\Console\Commands\AmoCrm
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class LeadSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'amo-crm-lead-sync {from?} {to?}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация лидов, компаний и задач с АМО СРМ';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $from = $this->argument('from') ? Carbon::parse($this->argument('from')) : Carbon::now()->addMonths(-1);
        $to = $this->argument('to') ? Carbon::parse($this->argument('to')) : Carbon::now();
        (new LeadSyncService($from, $to))->start();
        (new DeletedLeadSyncService($from, $to))->start();
    }
}
