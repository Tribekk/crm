<?php

namespace App\Console\Commands;

use App\Crm\Models\CrmDealCommission;
use App\Crm\Modules\Deal\Service\DealCommissionService;
use Illuminate\Console\Command;
use Illuminate\Contracts\Database\Eloquent\Builder;

class DealCommissionRecalculate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deal-commission-recalculate';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $commissions = CrmDealCommission::with(['deal'])
            ->whereNotNull('income')->get();
        /** @var CrmDealCommission $commission */
        foreach ($commissions as $commission) {
            (new DealCommissionService($commission->deal))->recalculate();
        }
    }
}
