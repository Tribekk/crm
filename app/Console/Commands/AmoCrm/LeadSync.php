<?php

namespace App\Console\Commands\AmoCrm;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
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
    protected $signature = 'amo-crm-lead-sync {--from=} {--to} {--clean}';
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
        if (!is_null($this->option('clean'))) {
            Cache::forget('amo_crm_lead_sync_from');
        }
        (new LeadSyncService($this->from(), $this->to()))->start();
        (new DeletedLeadSyncService($this->from(), $this->to()))->start();
    }

    private function from(): Carbon
    {
        if ($this->option('from')) {
            return Carbon::parse($this->option('from'));
        }
        $from = Cache::has('amo_crm_lead_sync_from')
            ? Cache::get('amo_crm_lead_sync_from')
            : Carbon::now()->addWeek(-1);
        Cache::set('amo_crm_lead_sync_from', Carbon::now());
        return $from;
    }

    private function to(): Carbon
    {
        return $this->option('to') ? Carbon::parse($this->option('to')) : Carbon::now();
    }
}
