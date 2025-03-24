<?php

namespace App\Console\Commands;

use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Crm\Modules\Deal\Service\DealCommissionService;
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
            ->whereNotNull('income')
            ->where('created_at', '>=', '2025-01-01 00:00:00')
            ->whereHas('deal', function (Builder $query) {
                $query->where('state', ActiveClientState::PAID->value);
            })
            ->get();
        /** @var CrmDealCommission $commission */
        foreach ($commissions as $commission) {
            (new DealCommissionService($commission->deal))->recalculate();
        }
    }
}
