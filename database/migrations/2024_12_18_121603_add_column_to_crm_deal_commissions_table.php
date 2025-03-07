<?php

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Service\DealCommissionService;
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
            $table->float('income')->nullable()->comment('Доход');
            $table->float('net_income')->nullable()->comment('Чистый доход');
        });
        $deals = CrmDeal::all();
        foreach ($deals as $deal) {
            (new DealCommissionService($deal))->recalculate();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_commissions', function (Blueprint $table) {
            $table->dropColumn('income');
            $table->dropColumn('net_income');
        });
    }
};
