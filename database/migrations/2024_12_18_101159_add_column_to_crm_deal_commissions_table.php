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
