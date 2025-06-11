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
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->uuid('state_id')->nullable()->comment('Статус сделки');
            $table->foreign('state_id')->references('id')->on('crm_states');
        });
        DB::update("UPDATE crm_deals SET state_id = (SELECT id FROM crm_states WHERE name = crm_deals.state)");
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->uuid('state_id')->nullable(false)->comment('Статус сделки')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('state_id');
        });
    }
};
