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
            ->whereHas('deal', function (Builder $query) {
                $query->whereIn('manager_user_id', [
                    '019482c0-f739-70e8-8056-413c306c7866', '019482c1-f70e-718c-854f-5471100e5035', '019482c0-c7d9-7047-8646-db0b44f21dad', '019482c1-af07-7021-bcfe-f30a7f19ae94', '019482c0-f28b-7358-89cf-15ec0e90c4ad', '019482c2-27eb-72b2-807e-98c974b84761', '019482c1-0977-7289-80b0-22c0bb4c0881', '019482c2-34e3-7104-9966-883460f12ce0', '019482c2-69ec-7307-8374-062a248996d2', '019482c0-fdb4-706b-a8ea-cd09395c3e0f', '019482c0-eca8-7372-a9e7-d4ad152b83e0', '019482c0-b239-7263-b648-a87741304bed', '019482c1-bfcc-7025-8c65-8bf3abeaccab', '019482c0-baf8-73d7-8a12-87e9504ee381'
                ]);
            })
            ->whereNotNull('income')->get();
        /** @var CrmDealCommission $commission */
        foreach ($commissions as $commission) {
            (new DealCommissionService($commission->deal))->recalculate();
        }
    }
}
