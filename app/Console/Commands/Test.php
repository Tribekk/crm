<?php

namespace App\Console\Commands;

use App\Crm\Models\CrmDeal;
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
            $deal = CrmDeal::where('amo_crm_id', $devDeal->amo_crm_id)->first();
            if (!$deal) {
                continue;
            }
            $deal = $deal->client_type ?? $devDeal->client_type;
            $deal = $deal->exec_sum ?? $devDeal->exec_sum;
            $deal = $deal->credit_sum ?? $devDeal->credit_sum;
            $deal = $deal->product_type ?? $devDeal->product_type;
            $deal = $deal->source_type ?? $devDeal->source_type;
            $deal = $deal->refusal_reason ?? $devDeal->refusal_reason;
            $deal = $deal->source_channel ?? $devDeal->source_channel;
            $deal = $deal->purchase_number ?? $devDeal->purchase_number;
            $deal = $deal->issued_channel ?? $devDeal->issued_channel;
            $deal = $deal->profile_type ?? $devDeal->profile_type;
            $deal = $deal->organization_id ?? $devDeal->organization_id;
            $deal = $deal->warranty_end_date ?? $devDeal->warranty_end_date;
            $deal = $deal->beneficiary_id ?? $devDeal->beneficiary_id;
            $deal = $deal->procurement_object ?? $devDeal->procurement_object;
            $deal = $deal->customer_type ?? $devDeal->customer_type;
            $deal = $deal->customer_id ?? $devDeal->customer_id;
            $deal = $deal->preliminary_budget ?? $devDeal->preliminary_budget;
            $deal = $deal->product_purpose ?? $devDeal->product_purpose;
            $deal = $deal->purchase_link ?? $devDeal->purchase_link;
            $deal = $deal->purchase_contract_number ?? $devDeal->purchase_contract_number;
            try {
                $deal->save();
            } catch (\Exception $exception) {
                Log::error('НЕ ПЕРЕНЕСЛИ СДЕЛКУ ' . $devDeal->id, [
                    'exception' => $exception
                ]);
            }
        }
    }
}
