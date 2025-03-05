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
            $deal->client_type = $deal->client_type ?? $devDeal->client_type;
            $deal->exec_sum = $deal->exec_sum ?? $devDeal->exec_sum;
            $deal->credit_sum = $deal->credit_sum ?? $devDeal->credit_sum;
            $deal->product_type = $deal->product_type ?? $devDeal->product_type;
            $deal->source_type = $deal->source_type ?? $devDeal->source_type;
            $deal->refusal_reason = $deal->refusal_reason ?? $devDeal->refusal_reason;
            $deal->source_channel = $deal->source_channel ?? $devDeal->source_channel;
            $deal->purchase_number = $deal->purchase_number ?? $devDeal->purchase_number;
            $deal->issued_channel = $deal->issued_channel ?? $devDeal->issued_channel;
            $deal->profile_type = $deal->profile_type ?? $devDeal->profile_type;
            $deal->organization_id = $deal->organization_id ?? $devDeal->organization_id;
            $deal->warranty_end_date = $deal->warranty_end_date ?? $devDeal->warranty_end_date;
            $deal->beneficiary_id = $deal->beneficiary_id ?? $devDeal->beneficiary_id;
            $deal->procurement_object = $deal->procurement_object ?? $devDeal->procurement_object;
            $deal->customer_type = $deal->customer_type ?? $devDeal->customer_type;
            $deal->customer_id = $deal->customer_id ?? $devDeal->customer_id;
            $deal->preliminary_budget = $deal->preliminary_budget ?? $devDeal->preliminary_budget;
            $deal->product_purpose = $deal->product_purpose ?? $devDeal->product_purpose;
            $deal->purchase_link = $deal->purchase_link ?? $devDeal->purchase_link;
            $deal->purchase_contract_number = $deal->purchase_contract_number ?? $devDeal->purchase_contract_number;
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
