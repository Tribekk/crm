<?php

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealCommission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->float('agents_commission')->nullable()->comment('Суммарная комиссия агентов');
        });
        $deals = CrmDeal::all();
        foreach ($deals as $deal) {
            if (!$deal->commission) {
                $commission = CrmDealCommission::create(['deal_id' => $deal->id]);
            } else {
                $commission = $deal->commission;
            }
            if ($deal->dealAgents->isNotEmpty()) {
                $commission->agents_commission = $deal->dealAgents->sum('commission');
                $commission->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dropColumn('agents_commission');
        });
    }
};
