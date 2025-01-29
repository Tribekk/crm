<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::delete("DELETE from crm_deal_agents WHERE deal_id IN (SELECT id from crm_deals WHERE board_id = (SELECT id FROM crm_boards WHERE type = 'LEADS'))");
        DB::delete("DELETE from crm_deal_commissions WHERE deal_id IN (SELECT id from crm_deals WHERE board_id = (SELECT id FROM crm_boards WHERE type = 'LEADS'))");
        DB::delete("DELETE from crm_deals WHERE board_id = (SELECT id FROM crm_boards WHERE type = 'LEADS')");
        DB::delete("DELETE from crm_boards WHERE type = 'LEADS'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
