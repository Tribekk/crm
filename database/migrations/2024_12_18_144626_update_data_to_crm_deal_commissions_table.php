<?php

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Service\DealCommissionService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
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
    }
};
