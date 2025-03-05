<?php

namespace App\Console\Commands;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAccountingDocument;
use App\Crm\Models\CrmDealAgent;
use App\Crm\Models\CrmDealCommission;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test-case';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $deals = DB::select("SELECT * FROM crm_deals_2");
        foreach ($deals as $devDeal) {
            /** @var CrmDeal $deal */
            $deal = CrmDeal::where('amo_crm_id', $devDeal->amo_crm_id)->first();
            if (!$deal) {
                continue;
            }
            $result = DB::select("SELECT * FROM crm_deal_agents_2 WHERE deal_id = ?", [$devDeal->id]);
            if (!empty($result)) {
                DB::delete('DELETE FROM crm_deal_agents WHERE crm_deal_id = ?', [$deal->id]);
                foreach ($result as $item) {
                    try {
                        CrmDealAgent::create([
                            'deal_id' => $deal->id,
                            'agent_id' => $item->agent_id,
                            'commission' => $item->commission,
                            'payment_status' => $item->payment_status,
                        ]);
                        Log::debug('сохранен агент ' . $devDeal->id);
                    } catch (\Exception $exception) {
                        Log::error('НЕ СОХРАНЕН АГЕНТ ' . $devDeal->id, [
                            'exception' => $exception
                        ]);
                    }

                }
            }
        }
    }
}
