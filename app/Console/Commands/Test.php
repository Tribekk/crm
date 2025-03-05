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
            $result = DB::select("SELECT * FROM crm_deal_commissions_2 WHERE deal_id = ?", [$devDeal->id]);
            $result = $result[0] ?? null;
            if (!empty($result)) {
                $commission = $deal->commission;
                if (!$commission) {
                    $commission = new CrmDealCommission();
                }
                $commission->deal_id = $result->deal_id;
                $commission->budget_company = $result->budget_company;
                $commission->rate = $result->rate;
                $commission->commission = $result->commission;
                $commission->budget = $result->budget;
                $commission->income_manager = $result->income_manager;
                $commission->income_leader = $result->income_leader;
                $commission->agents_commission = $result->agents_commission;
                $commission->income = $result->income;
                $commission->net_income = $result->net_income;
                $commission->vat = $result->vat;
                $commission->vat_sum = $result->vat_sum;
                $commission->price = $result->price;
                $commission->commission_payment_status = $result->commission_payment_status;
                $commission->budget_paid_for = $result->budget_paid_for;
                $commission->income_by_budget = $result->income_by_budget;
                $commission->income_manager_by_budget = $result->income_manager_by_budget;
                $commission->income_leader_by_budget = $result->income_leader_by_budget;
                $commission->net_income_by_budget = $result->net_income_by_budget;
                $commission->income_by_commission = $result->income_by_commission;
                $commission->income_manager_by_commission = $result->income_manager_by_commission;
                $commission->income_leader_by_commission = $result->income_leader_by_commission;
                $commission->net_income_by_commission = $result->net_income_by_commission;
                try {
                    $commission->save();
                    Log::debug('сохранена комиссия ' . $result->deal_id);
                } catch (\Exception $exception) {
                    Log::error('НЕ СОХРАНЕНА КОМИССИЯ ' . $result->deal_id, [
                        'exception' => $exception
                    ]);
                }
            }

            $result = DB::select("SELECT * FROM crm_deal_accounting_documents_2 WHERE crm_deal_id = ?", [$devDeal->id]);
            if (!empty($result)) {
                DB::delete('DELETE FROM crm_deal_accounting_documents WHERE crm_deal_id = ?', [$devDeal->id]);
                foreach ($result as $item) {
                    try {
                        CrmDealAccountingDocument::create([
                            'crm_deal_id' => $devDeal->id,
                            'document_id' => $item->document_id,
                            'document_generator_id' => $item->document_generator_id,
                            'path' => $item->path,
                            'creator_user_id' => $item->creator_user_id,
                            'number' => $item->number,
                            'date' => $item->date,
                            'title' => $item->title,
                        ]);
                        Log::debug('сохранен док ' . $devDeal->id);
                    } catch (\Exception $exception) {
                        Log::error('НЕ СОХРАНЕН ДОК ' . $devDeal->id, [
                            'exception' => $exception
                        ]);
                    }

                }
            }

            $result = DB::select("SELECT * FROM crm_deal_agents_2 WHERE deal_id = ?", [$devDeal->id]);
            $result = $result[0] ?? null;
            if (!empty($result)) {
                $agent = $deal->dealAgents;
                if (!$agent) {
                    $agent = new CrmDealAgent();
                }
                $agent->deal_id = $result->deal_id;
                $agent->agent_id = $result->agent_id;
                $agent->commission = $result->commission;
                $agent->payment_status = $result->payment_status;
                try {
                    $agent->save();
                    Log::debug('сохранен агент ' . $result->deal_id);
                } catch (\Exception $exception) {
                    Log::error('НЕ СОХРАНЕН АГЕНТ ' . $result->deal_id, [
                        'exception' => $exception
                    ]);
                }
            }
        }
    }
}
