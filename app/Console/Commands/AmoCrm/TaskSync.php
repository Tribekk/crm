<?php

namespace App\Console\Commands\AmoCrm;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\AmoCrmSync\DeletedLeadSyncService;
use Modules\AmoCrmSync\LeadSyncService;
use Modules\AmoCrmSync\TaskSyncService;

/**
 * Class LeadSync
 *
 * @package App\Console\Commands\AmoCrm
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class TaskSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'amo-crm-task-sync {--from=} {--to} {--clean}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация задач с АМО СРМ';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        if ($this->option('clean') === 'true') {
            Setting::where('name', 'AMO_CRM_LAST_TASK_SYNC')->delete();
        }
        $from = $this->from();
        $to = $this->to();
        (new TaskSyncService($from, $to))->start();
    }

    private function from(): Carbon
    {
        if ($this->option('from')) {
            return Carbon::parse($this->option('from'));
        }
        $from = Setting::getSetting('AMO_CRM_LAST_TASK_SYNC');
        $from = $from ? Carbon::parse($from) : Carbon::now()->addWeek(-1);
        Setting::updateOrCreate([
            'name' => 'AMO_CRM_LAST_TASK_SYNC'
        ], [
            'name' => 'AMO_CRM_LAST_TASK_SYNC',
            'value' => Carbon::now(),
        ]);
        return $from;
    }

    private function to(): Carbon|null
    {
        return $this->option('to') ? Carbon::parse($this->option('to')) : null;
    }
}
