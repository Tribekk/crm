<?php

namespace App\Console\Commands\AmoCrm;

use App\Models\Setting;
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
        if ($this->option('clean') === 'true') {
            Setting::where('name', 'AMO_CRM_LAST_SYNC')->delete();
        }
        $from = $this->from();
        $to = $this->to();
        (new LeadSyncService($from, $to))->start();
        (new DeletedLeadSyncService($from, $to))->start();
    }

    private function from(): Carbon
    {
        if ($this->option('from')) {
            return Carbon::parse($this->option('from'));
        }
        $from = Setting::getSetting('AMO_CRM_LAST_SYNC');
        $from = $from ? Carbon::parse($from) : Carbon::now()->addWeek(-1);
        Setting::updateOrCreate([
            'name' => 'AMO_CRM_LAST_SYNC'
        ], [
            'name' => 'AMO_CRM_LAST_SYNC',
            'value' => Carbon::now(),
        ]);
        return $from;
    }

    private function to(): Carbon
    {
        return $this->option('to') ? Carbon::parse($this->option('to')) : Carbon::now();
    }
}
