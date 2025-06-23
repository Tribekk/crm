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
        DB::update("UPDATE crm_states SET color = '#FEF4DB' WHERE name = 'DOCUMENTS_REQUESTED'");
        DB::update("UPDATE crm_states SET color = '#FEF4DB' WHERE name = 'WITH_DOCUMENTS'");
        DB::update("UPDATE crm_states SET color = '#FEB9C6' WHERE name = 'DOCUMENTS_RECEIVED'");
        DB::update("UPDATE crm_states SET color = '#FEB9C6' WHERE name = 'ANALYTICS'");
        DB::update("UPDATE crm_states SET color = '#EDD1EC' WHERE name = 'FOR_CALLS'");
        DB::update("UPDATE crm_states SET color = '#E1BEE7' WHERE name = 'ANALYZING_BID'");
        DB::update("UPDATE crm_states SET color = '#C5CAE9' WHERE name = 'SENT_TO_BANK'");
        DB::update("UPDATE crm_states SET color = '#DFBCB2' WHERE name = 'WITHOUT_DOCUMENTS'");
        DB::update("UPDATE crm_states SET color = '#FAAB01' WHERE name = 'FOR_REMOVAL'");
        DB::update("UPDATE crm_states SET color = '#806491' WHERE name = 'WAS_APPROVED'");
        DB::update("UPDATE crm_states SET color = '#E4E8F4' WHERE name = 'NEW_BID'");
        DB::update("UPDATE crm_states SET color = '#CFE2A4' WHERE name = 'APPROVED'");
        DB::update("UPDATE crm_states SET color = '#E0E1E3' WHERE name = 'PAID'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
